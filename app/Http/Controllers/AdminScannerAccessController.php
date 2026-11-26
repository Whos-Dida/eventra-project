<?php

namespace App\Http\Controllers;

use App\Mail\ScannerAccessIssued;
use App\Models\Event;
use App\Models\OrganizerEventAccess;
use App\Models\User;
use App\Services\ScannerAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AdminScannerAccessController extends Controller
{
    public function index(): View
    {
        $organizers = User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'organizer'))
            ->orderBy('name')
            ->get();

        $events = Event::query()->orderByDesc('starts_at')->get();
        $accesses = OrganizerEventAccess::query()
            ->with(['organizer:id,name,email', 'event:id,title', 'grantedBy:id,name'])
            ->latest()
            ->paginate(20);

        return view('admin.scanner-access.index', compact('organizers', 'events', 'accesses'));
    }

    public function store(Request $request, ScannerAccessService $service): RedirectResponse
    {
        $validated = $request->validate([
            'access_type' => ['required', 'in:invitation,direct'],
            'organizer_id' => ['required', 'exists:users,id'],
            'event_id' => ['required', 'exists:events,id'],
            'expires_in_hours' => ['exclude_unless:access_type,invitation', 'required', 'integer', 'min:1', 'max:168'],
        ]);

        $organizer = User::query()->findOrFail($validated['organizer_id']);
        $event = Event::query()->findOrFail($validated['event_id']);

        abort_unless($organizer->hasRole('organizer'), 422, 'Pengguna yang dipilih bukan organizer.');

        if ($validated['access_type'] === 'direct') {
            $service->grantDirectly($request->user(), $organizer, $event);

            return back()->with('success', 'Izin scanner untuk '.$event->title.' langsung diaktifkan.');
        }

        [$access, $rawToken] = $service->invite(
            $request->user(),
            $organizer,
            $event,
            $validated['expires_in_hours'],
        );

        $activationUrl = route('organizer.scanner-access.activate', ['token' => $rawToken]);
        try {
            Mail::to($organizer)->send(new ScannerAccessIssued($access, $activationUrl));

            return back()->with('success', 'Undangan akses scanner berhasil dibuat dan dikirim.');
        } catch (TransportExceptionInterface) {
            return back()
                ->with('warning', 'Undangan dibuat, tetapi email gagal dikirim.')
                ->with('scanner_activation_url', $activationUrl);
        }
    }

    public function destroy(OrganizerEventAccess $access, ScannerAccessService $service): RedirectResponse
    {
        $service->revoke($access);

        return back()->with('success', 'Akses scanner berhasil dicabut.');
    }
}
