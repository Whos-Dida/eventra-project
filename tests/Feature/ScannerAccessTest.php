<?php

use App\Mail\ScannerAccessIssued;
use App\Models\Category;
use App\Models\Event;
use App\Models\OrganizerEventAccess;
use App\Models\Role;
use App\Models\User;
use App\Services\ScannerAccessService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

function scannerUser(string $roleSlug): User
{
    $role = Role::query()->firstOrCreate(['slug' => $roleSlug], ['name' => ucfirst($roleSlug)]);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    return $user;
}

function scannerEvent(User $organizer): Event
{
    $category = Category::factory()->create(['is_active' => true]);

    return Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'is_published' => true,
    ]);
}

it('stores only a SHA-256 hash of the scanner invitation token', function () {
    $administrator = scannerUser('administrator');
    $organizer = scannerUser('organizer');
    $event = scannerEvent($organizer);

    [$access, $rawToken] = app(ScannerAccessService::class)->invite($administrator, $organizer, $event);

    expect($access->invitation_token_hash)->toBe(hash('sha256', $rawToken))
        ->and($access->invitation_token_hash)->not->toBe($rawToken)
        ->and($access->invitation_expires_at)->not->toBeNull();

    $this->assertDatabaseHas('organizer_event_access', [
        'id' => $access->id,
        'invitation_token_hash' => hash('sha256', $rawToken),
    ]);
    $this->assertDatabaseMissing('organizer_event_access', ['invitation_token_hash' => $rawToken]);
});

it('allows the intended organizer to activate a valid invitation once', function () {
    $administrator = scannerUser('administrator');
    $organizer = scannerUser('organizer');
    $event = scannerEvent($organizer);

    [$access, $rawToken] = app(ScannerAccessService::class)->invite($administrator, $organizer, $event);

    $activated = app(ScannerAccessService::class)->activate($organizer, $rawToken);

    expect($activated->invitation_used_at)->not->toBeNull()
        ->and(app(ScannerAccessService::class)->isGranted($organizer, $event))->toBeTrue();

    expect(fn () => app(ScannerAccessService::class)->activate($organizer, $rawToken))
        ->toThrow(ValidationException::class);
});

it('rejects an invitation for the wrong organizer', function () {
    $administrator = scannerUser('administrator');
    $organizer = scannerUser('organizer');
    $otherOrganizer = scannerUser('organizer');
    $event = scannerEvent($organizer);

    [, $rawToken] = app(ScannerAccessService::class)->invite($administrator, $organizer, $event);

    expect(fn () => app(ScannerAccessService::class)->activate($otherOrganizer, $rawToken))
        ->toThrow(ValidationException::class);
});

it('rejects an expired invitation', function () {
    $administrator = scannerUser('administrator');
    $organizer = scannerUser('organizer');
    $event = scannerEvent($organizer);

    [$access, $rawToken] = app(ScannerAccessService::class)->invite($administrator, $organizer, $event, 1);
    $access->update(['invitation_expires_at' => now()->subMinute()]);

    expect(fn () => app(ScannerAccessService::class)->activate($organizer, $rawToken))
        ->toThrow(ValidationException::class);
});

it('revokes scanner access immediately', function () {
    $administrator = scannerUser('administrator');
    $organizer = scannerUser('organizer');
    $event = scannerEvent($organizer);

    [$access, $rawToken] = app(ScannerAccessService::class)->invite($administrator, $organizer, $event);
    app(ScannerAccessService::class)->activate($organizer, $rawToken);
    app(ScannerAccessService::class)->revoke($access->fresh());

    expect(app(ScannerAccessService::class)->isGranted($organizer, $event))->toBeFalse();
});

it('sends scanner invitations synchronously to the intended organizer', function () {
    Mail::fake();

    $administrator = scannerUser('administrator');
    $organizer = scannerUser('organizer');
    $event = scannerEvent($organizer);

    $this->actingAs($administrator)
        ->post('/admin/scanner-access', [
            'organizer_id' => $organizer->id,
            'event_id' => $event->id,
            'access_type' => 'invitation',
            'expires_in_hours' => 24,
        ])
        ->assertRedirect();

    Mail::assertSent(ScannerAccessIssued::class, function (ScannerAccessIssued $mail) use ($organizer) {
        return $mail->hasTo($organizer->email);
    });
});

it('allows administrators to activate scanner access directly from the web', function () {
    $administrator = scannerUser('administrator');
    $organizer = scannerUser('organizer');
    $event = scannerEvent($organizer);

    $this->actingAs($administrator)
        ->get('/admin/scanner-access')
        ->assertOk()
        ->assertDontSeeText('Atur Akses Scanner')
        ->assertDontSeeText('Aktifkan langsung lewat web');

    $this->actingAs($administrator)
        ->post('/admin/scanner-access', [
            'organizer_id' => $organizer->id,
            'event_id' => $event->id,
            'access_type' => 'direct',
        ])
        ->assertRedirect()
        ->assertSessionHas('success', 'Izin scanner untuk '.$event->title.' langsung diaktifkan.');

    $this->assertDatabaseHas('organizer_event_access', [
        'organizer_id' => $organizer->id,
        'event_id' => $event->id,
        'invitation_token_hash' => null,
        'revoked_at' => null,
    ]);
    $access = OrganizerEventAccess::query()
        ->where('organizer_id', $organizer->id)
        ->where('event_id', $event->id)
        ->firstOrFail();
    expect($access->invitation_used_at)->not->toBeNull();
    expect(app(ScannerAccessService::class)->isGranted($organizer, $event))->toBeTrue();
});

it('allows administrators to assign the combined organizer and scanner role from scanner access', function () {
    $administrator = scannerUser('administrator');
    $participant = scannerUser('participant');
    Mail::fake();

    $this->actingAs($administrator)
        ->get('/admin/scanner-access')
        ->assertOk()
        ->assertSeeText('Ubah Role Organizer / Scanner')
        ->assertSee('value="organizer"', false)
        ->assertDontSee('value="scanner"', false);

    $this->actingAs($administrator)
        ->patch('/admin/scanner-access/role', [
            'email' => $participant->email,
            'role' => 'organizer',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($participant->fresh()->hasRole('organizer'))->toBeTrue()
        ->and($participant->fresh()->hasRole('participant'))->toBeFalse();
    Mail::assertNothingOutgoing();
});

it('prevents administrators from changing their own role through scanner access', function () {
    $administrator = scannerUser('administrator');

    $this->actingAs($administrator)
        ->patch('/admin/scanner-access/role', [
            'email' => $administrator->email,
            'role' => 'participant',
        ])
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($administrator->fresh()->hasRole('administrator'))->toBeTrue();
});

it('allows only administrators to manage scanner invitations', function () {
    $organizer = scannerUser('organizer');

    $this->actingAs($organizer)
        ->get('/admin/scanner-access')
        ->assertForbidden();

    $this->actingAs($organizer)
        ->patch('/admin/scanner-access/role', [
            'email' => $organizer->email,
            'role' => 'participant',
        ])
        ->assertForbidden();
});
