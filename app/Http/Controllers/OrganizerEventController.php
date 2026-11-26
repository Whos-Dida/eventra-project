<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrganizerEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Event::class);

        $events = Event::query()
            ->when(
                ! $request->user()->hasRole('administrator'),
                fn ($query) => $query->where('organizer_id', $request->user()->id),
            )
            ->withCount(['registrations as confirmed_registrations_count' => fn ($query) => $query->where('status', 'confirmed')])
            ->with('category:id,name')
            ->latest('starts_at')
            ->paginate(12);

        return view('organizer.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        Gate::authorize('create', Event::class);

        return view('organizer.events.create', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRequest $request): RedirectResponse
    {
        Gate::authorize('create', Event::class);

        $data = $request->validated();
        $data['organizer_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('event-covers', 'public');
        }

        $event = Event::create($data);

        return to_route('organizer.events.show', $event)
            ->with('success', 'Acara berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event): View
    {
        Gate::authorize('view', $event);

        $event->load(['category:id,name', 'registrations.participant:id,name,email']);

        return view('organizer.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);

        return view('organizer.events.edit', [
            'event' => $event,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover_image')) {
            if ($event->cover_image) {
                Storage::disk('public')->delete($event->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')->store('event-covers', 'public');
        }

        if ($event->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $event->id);
        }

        $event->update($data);

        return to_route('organizer.events.show', $event)
            ->with('success', 'Perubahan acara berhasil disimpan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event): RedirectResponse
    {
        Gate::authorize('delete', $event);

        if ($event->cover_image) {
            Storage::disk('public')->delete($event->cover_image);
        }

        $event->delete();

        return to_route('organizer.events.index')
            ->with('success', 'Acara berhasil dihapus.');
    }

    public function togglePublication(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $event->update(['is_published' => ! $event->is_published]);

        $message = $event->is_published ? 'Acara berhasil dipublikasikan.' : 'Acara berhasil dijadikan draft.';

        return back()->with('success', $message);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (Event::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($query, $id) => $query->whereKeyNot($id))->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
