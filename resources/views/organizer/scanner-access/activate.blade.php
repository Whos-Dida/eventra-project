<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Aktivasi Akses Scanner</h2></x-slot>
    <div class="container py-5"><div class="row justify-content-center"><div class="col-lg-6"><div class="card border-0 text-center p-4 p-lg-5"><div class="category-icon mx-auto mb-3">S</div><h1 class="h4 fw-bold">Aktifkan Akses Scanner</h1><p class="text-secondary">Dengan mengaktifkan undangan ini, akun Anda menerima izin scanner untuk acara yang ditentukan.</p><form method="POST" action="{{ route('organizer.scanner-access.activate.store', $token) }}">@csrf @if($errors->any())<div class="alert alert-danger text-start">{{ $errors->first('token') }}</div>@endif<button class="btn btn-primary w-100" type="submit">Aktifkan Undangan</button></form></div></div></div></div>
</x-app-layout>
