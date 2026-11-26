<?php

namespace App\Http\Controllers;

use App\Exports\EventParticipantsExport;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OrganizerReportController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->where('organizer_id', $request->user()->id)
            ->withCount(['registrations', 'checkins'])
            ->latest('starts_at')
            ->paginate(12);

        return view('organizer.reports.index', compact('events'));
    }

    public function export(Request $request, Event $event): BinaryFileResponse
    {
        Gate::authorize('view', $event);

        return Excel::download(
            new EventParticipantsExport($event),
            'peserta-'.($event->slug ?: $event->id).'.xlsx',
        );
    }
}
