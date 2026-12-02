<?php

namespace App\Http\Controllers;

use App\Models\Checkin;
use App\Models\Event;
use App\Services\CheckinService;
use App\Services\ScannerAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizerCheckinController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->when(! $request->user()->hasRole('organizer'), fn ($query) => $query
                ->whereHas('scannerAccess', fn ($accessQuery) => $accessQuery
                    ->where('organizer_id', $request->user()->id)
                    ->whereNull('revoked_at')
                    ->whereNotNull('invitation_used_at')))
            ->orderByDesc('starts_at')
            ->get(['id', 'title', 'starts_at']);

        return view('organizer.scanner.index', compact('events'));
    }

    public function show(Request $request, Event $event, ScannerAccessService $accessService): View
    {
        abort_unless(
            $request->user()->hasRole('organizer') || $accessService->isGranted($request->user(), $event),
            403,
        );

        $checkins = Checkin::query()
            ->where('organizer_id', $request->user()->id)
            ->where('event_id', $event->id)
            ->with('ticket.registration.participant:id,name')
            ->latest('checked_in_at')
            ->limit(20)
            ->get()
            ->map(static fn (Checkin $checkin): array => [
                'participant_name' => $checkin->ticket->registration->participant->name,
                'ticket_code' => $checkin->ticket->ticket_code,
                'checked_in_at' => $checkin->checked_in_at->translatedFormat('d M Y • H:i'),
            ])
            ->values();

        return view('organizer.scanner.show', [
            'event' => $event,
            'recentCheckins' => $checkins,
        ]);
    }

    public function scan(Request $request, Event $event, CheckinService $service): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:2048'],
        ]);

        $rawToken = $this->extractRawToken($validated['token']);

        return response()->json(
            $service->checkIn($request->user(), $event, $rawToken, 'qr'),
        );
    }

    public function manual(Request $request, Event $event, CheckinService $service): JsonResponse
    {
        $validated = $request->validate([
            'ticket_code' => ['required', 'string', 'max:40'],
        ]);

        return response()->json(
            $service->manualCheckIn($request->user(), $event, $validated['ticket_code'], 'manual'),
        );
    }

    private function extractRawToken(string $value): string
    {
        $value = trim($value);

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            $path = parse_url($value, PHP_URL_PATH);

            if (is_string($path)) {
                $segments = array_values(array_filter(explode('/', $path)));

                if ($segments !== []) {
                    return (string) end($segments);
                }
            }
        }

        return $value;
    }
}
