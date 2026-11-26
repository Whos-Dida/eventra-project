<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Autentikasi' }} — {{ config('app.name', 'EVENTRA') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-page">
        <main class="container-fluid">
            <div class="row min-vh-100 justify-content-center align-items-center py-4">
                <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">
                    <div class="text-center mb-4">
                        <a href="{{ route('home') }}" class="auth-brand fs-3" aria-label="Beranda EVENTRA">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white me-2" style="width:42px;height:42px">E</span>
                            EVENTRA
                        </a>
                    </div>

                    <div class="card border-0 shadow-soft">
                        <div class="card-body p-4 p-md-5">
                            {{ $slot }}
                        </div>
                    </div>

                    <p class="text-center text-secondary small mt-4 mb-0">
                        &copy; {{ date('Y') }} EVENTRA. Semua hak dilindungi.
                    </p>
                </div>
            </div>
        </main>
    </body>
</html>
