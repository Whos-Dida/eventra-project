<?php

namespace App\Http\Controllers;

use App\Services\ScannerAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizerScannerActivationController extends Controller
{
    public function show(Request $request, string $token): View
    {
        return view('organizer.scanner-access.activate', [
            'token' => $token,
        ]);
    }

    public function store(Request $request, string $token, ScannerAccessService $service): RedirectResponse
    {
        $access = $service->activate($request->user(), $token);

        return to_route('organizer.dashboard')
            ->with('success', 'Akses scanner untuk '.$access->event->title.' berhasil diaktifkan.');
    }
}
