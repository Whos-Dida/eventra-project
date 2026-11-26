<article class="card border-0 h-100 overflow-hidden">
    @if($event->cover_image)
        <img class="event-card-image w-100" src="{{ asset('storage/'.$event->cover_image) }}" alt="{{ $event->title }}">
    @else
        <div class="event-card-image d-flex align-items-end p-4" style="background:linear-gradient(135deg,#dbeafe,#eff6ff)"><span class="badge text-bg-primary">{{ $event->category->name }}</span></div>
    @endif
    <div class="card-body p-4">
        <p class="small text-primary fw-bold mb-2">{{ $event->starts_at->translatedFormat('l, d M Y • H:i') }}</p>
        <h3 class="h5 fw-bold"><a class="text-dark text-decoration-none" href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a></h3>
        <p class="text-secondary small mb-3">{{ Str::limit($event->location, 70) }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-secondary">{{ $event->organizer->name }}</small>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('events.show', $event->slug) }}">Detail</a>
        </div>
    </div>
</article>
