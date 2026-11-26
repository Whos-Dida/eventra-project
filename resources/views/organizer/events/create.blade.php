<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Buat Acara</h2></x-slot>
    <div class="container py-4"><div class="card border-0 shadow-sm"><div class="card-body p-4"><form method="POST" action="{{ route('organizer.events.store') }}" enctype="multipart/form-data">@include('organizer.events._form')<div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-outline-secondary" href="{{ route('organizer.events.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan Acara</button></div></form></div></div></div>
</x-app-layout>
