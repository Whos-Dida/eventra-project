<?php

namespace App\Http\Controllers;

use App\Models\Checkin;
use App\Models\Event;
use App\Services\CheckinService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizerCheckinController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->whereHas('scannerAccess', fn ($query) => $query
                ->where('organizer_id', $request->user()->id)
                ->whereNull('revoked_at')
                ->whereNotNull('invitation_used_at'))
            ->orderByDesc('starts_at')
            ->get(['id', 'title', 'starts_at']);

        $checkins = Checkin::query()
            ->where('organizer_id', $request->user()->id)
            ->with(['ticket.registration.participant:id,name', 'ticket.registration.event:id,title', 'event:id,title'])
            ->latest('checked_in_at')
            ->limit(20)
            ->get();

        return view('organizer.scanner.index', compact('events', 'checkins'));
    }

    public function scan(Request $request, CheckinService $service): JsonResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'token' => ['required', 'string', 'max:2048'],
        ]);

        $event = Event::query()->findOrFail($validated['event_id']);

        $rawToken = $this->extractRawToken($validated['token']);

        return response()->json(
            $service->checkIn($request->user(), $event, $rawToken, 'qr'),
        );
    }

    public function manual(Request $request, CheckinService $service): JsonResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'ticket_code' => ['required', 'string', 'max:40'],
        ]);

        $event = Event::query()->findOrFail($validated['event_id']);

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
