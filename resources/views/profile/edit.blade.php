<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Profil Saya</h2></x-slot>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 h-100"><div class="card-body p-4">@include('profile.partials.update-profile-information-form')</div></div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 h-100"><div class="card-body p-4">@include('profile.partials.update-password-form')</div></div>
            </div>
            <div class="col-12">
                <div class="card border-0"><div class="card-body p-4">@include('profile.partials.delete-user-form')</div></div>
            </div>
        </div>
    </div>
</x-app-layout>
