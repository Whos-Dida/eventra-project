<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\User;

test('homepage renders successfully', function () {
    $this->get('/')->assertOk()->assertSeeText('Discover Events');
});

test('event listing renders only published upcoming events', function () {
    $organizer = User::factory()->create();
    $category = Category::factory()->create();

    Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'title' => 'Acara Publik Tampil',
        'is_published' => true,
        'starts_at' => now()->addWeek(),
    ]);

    Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'title' => 'Acara Draft Tersembunyi',
        'is_published' => false,
        'starts_at' => now()->addWeek(),
    ]);

    $this->get('/events')
        ->assertOk()
        ->assertSeeText('Acara Publik Tampil')
        ->assertDontSeeText('Acara Draft Tersembunyi');
});

test('event detail renders a published event and hides an unpublished event', function () {
    $organizer = User::factory()->create();
    $category = Category::factory()->create();

    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'title' => 'Konferensi EVENTRA',
        'slug' => 'konferensi-eventra',
        'is_published' => true,
    ]);

    $this->get('/events/'.$event->slug)
        ->assertOk()
        ->assertSeeText('Konferensi EVENTRA')
        ->assertSeeText('Sisa kapasitas');

    $event->update(['is_published' => false]);

    $this->get('/events/'.$event->slug)->assertNotFound();
});

test('event listing filters by title category and date', function () {
    $organizer = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Teknologi', 'slug' => 'teknologi']);

    Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'title' => 'Festival Laravel',
        'starts_at' => now()->addMonth()->startOfDay(),
        'is_published' => true,
    ]);

    $this->get('/events?search=Laravel&category=teknologi&date='.now()->addMonth()->format('Y-m-d'))
        ->assertOk()
        ->assertSeeText('Festival Laravel');
});

test('category listing renders active categories', function () {
    Category::factory()->create(['name' => 'Musik', 'slug' => 'musik', 'is_active' => true]);
    Category::factory()->create(['name' => 'Arsip Lama', 'slug' => 'arsip-lama', 'is_active' => false]);

    $this->get('/categories')
        ->assertOk()
        ->assertSeeText('Musik')
        ->assertDontSeeText('Arsip Lama');
});
