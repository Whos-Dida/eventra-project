<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    public function home(): View
    {
        $featuredEvents = Event::query()
            ->where('is_published', true)
            ->where('starts_at', '>=', now())
            ->with(['category:id,name,slug', 'organizer:id,name,avatar'])
            ->withCount(['registrations as confirmed_registrations_count' => fn ($query) => $query->where('status', 'confirmed')])
            ->orderBy('starts_at')
            ->limit(6)
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(8)
            ->get();

        return view('public.home', [
            'featuredEvents' => $featuredEvents,
            'categories' => $categories,
        ]);
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:120'],
            'date' => ['nullable', 'date'],
        ]);

        $events = Event::query()
            ->where('is_published', true)
            ->where('starts_at', '>=', now())
            ->with(['category:id,name,slug', 'organizer:id,name,avatar'])
            ->withCount(['registrations as confirmed_registrations_count' => fn ($query) => $query->where('status', 'confirmed')])
            ->when($validated['search'] ?? null, fn ($query, $search) => $query->where('title', 'like', '%'.$search.'%'))
            ->when($validated['category'] ?? null, fn ($query, $categorySlug) => $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug)))
            ->when($validated['date'] ?? null, fn ($query, $date) => $query->whereDate('starts_at', $date))
            ->orderBy('starts_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('public.events.index', [
            'events' => $events,
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): View
    {
        $event = Event::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->with(['category:id,name,slug', 'organizer:id,name,avatar', 'images'])
            ->withCount(['registrations as confirmed_registrations_count' => fn ($query) => $query->where('status', 'confirmed')])
            ->firstOrFail();

        $availableCapacity = max(0, $event->capacity - $event->confirmed_registrations_count);

        $participantRegistration = auth()->check()
            ? $event->registrations()->where('participant_id', auth()->id())->first()
            : null;

        return view('public.events.show', [
            'event' => $event,
            'availableCapacity' => $availableCapacity,
            'participantRegistration' => $participantRegistration,
        ]);
    }
}
