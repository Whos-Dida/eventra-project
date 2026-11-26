<?php

namespace App\Http\Controllers;

use App\Models\Checkin;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function participant(Request $request): View
    {
        $user = $request->user();
        $recentRegistrations = $user->registrations()
            ->with('event:id,title,starts_at,location')
            ->latest('registered_at')
            ->limit(5)
            ->get();

        return view('dashboards.participant', [
            'user' => $user,
            'stats' => [
                'registrations' => $user->registrations()->count(),
                'upcoming' => $user->registrations()->whereHas('event', fn ($query) => $query->where('starts_at', '>=', now())->whereNull('deleted_at'))->count(),
                'tickets' => $user->registrations()->where('status', 'confirmed')->whereHas('ticket')->count(),
                'attended' => $user->registrations()->whereHas('ticket.checkin')->count(),
            ],
            'recentRegistrations' => $recentRegistrations,
        ]);
    }

    public function organizer(Request $request): View
    {
        $user = $request->user();
        $events = $user->organizedEvents()
            ->withCount(['registrations', 'checkins'])
            ->latest('starts_at')
            ->limit(5)
            ->get();
        $eventIds = $user->organizedEvents()->pluck('id');
        $totalRegistrations = Registration::whereIn('event_id', $eventIds)->count();
        $totalCheckins = Checkin::whereIn('event_id', $eventIds)->count();

        return view('dashboards.organizer', [
            'user' => $user,
            'stats' => [
                'events' => $eventIds->count(),
                'registrations' => $totalRegistrations,
                'checkins' => $totalCheckins,
                'attendance' => $totalRegistrations > 0 ? round(($totalCheckins / $totalRegistrations) * 100, 1) : 0,
            ],
            'recentEvents' => $events,
        ]);
    }

    public function admin(Request $request): View
    {
        $labels = [];
        $registrations = [];

        for ($index = 6; $index >= 0; $index--) {
            $date = now()->subDays($index)->toDateString();
            $labels[] = now()->subDays($index)->translatedFormat('d M');
            $registrations[] = Registration::whereDate('created_at', $date)->count();
        }

        return view('dashboards.admin', [
            'user' => $request->user(),
            'counts' => [
                'users' => User::count(),
                'participants' => User::whereHas('roles', fn ($query) => $query->where('slug', 'participant'))->count(),
                'organizers' => User::whereHas('roles', fn ($query) => $query->where('slug', 'organizer'))->count(),
                'events' => Event::count(),
                'published_events' => Event::where('is_published', true)->count(),
                'registrations' => Registration::count(),
                'checkins' => Checkin::count(),
            ],
            'chart' => [
                'labels' => $labels,
                'registrations' => $registrations,
            ],
        ]);
    }

    public function redirect(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user?->hasRole('administrator')) {
            return to_route('admin.dashboard');
        }

        if ($user?->hasRole('organizer')) {
            return to_route('organizer.dashboard');
        }

        return to_route('participant.dashboard');
    }
}
