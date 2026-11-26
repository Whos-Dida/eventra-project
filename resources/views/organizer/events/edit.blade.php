<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Edit Acara</h2></x-slot>
    <div class="container py-4"><div class="card border-0 shadow-sm"><div class="card-body p-4"><form method="POST" action="{{ route('organizer.events.update', $event) }}" enctype="multipart/form-data">@method('PUT')@include('organizer.events._form', ['event' => $event])<div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-outline-secondary" href="{{ route('organizer.events.show', $event) }}">Batal</a><button class="btn btn-primary" type="submit">Simpan Perubahan</button></div></form></div></div></div>
</x-app-layout>
