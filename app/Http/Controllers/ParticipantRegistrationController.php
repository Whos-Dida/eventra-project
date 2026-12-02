<?php

namespace App\Http\Controllers;

use App\Jobs\SendTicketEmail;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Registration;
use App\Services\RegistrationService;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParticipantRegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = Registration::query()
            ->where('participant_id', $request->user()->id)
            ->with(['event.category:id,name', 'event.organizer:id,name'])
            ->latest('registered_at')
            ->paginate(12);

        return view('participant.registrations.index', compact('registrations'));
    }

    public function store(Request $request, Event $event, RegistrationService $service, TicketService $ticketService): RedirectResponse
    {
        $registration = $service->register($request->user(), $event);

        if ($registration->status === 'confirmed') {
            [$ticket, $rawToken] = $ticketService->issue($registration);

            $emailLog = EmailLog::create([
                'user_id' => $registration->participant_id,
                'recipient_email' => $registration->participant->email,
                'subject' => 'Tiket EVENTRA — '.$registration->event->title,
                'template' => 'mail.tickets.issued',
                'status' => 'queued',
                'attempts' => 0,
            ]);

            SendTicketEmail::dispatch($ticket->id, $rawToken, $emailLog->id)
                ->onConnection('deferred');
        }

        $message = $registration->status === 'waitlisted'
            ? 'Acara telah penuh. Anda ditempatkan dalam daftar tunggu.'
            : 'Pendaftaran berhasil dikonfirmasi. Tiket sedang dikirim ke email Anda.';

        return to_route('events.show', ['slug' => $event->slug])
            ->with('success', $message);
    }

    public function destroy(Request $request, Registration $registration, RegistrationService $service): RedirectResponse
    {
        $service->cancel($request->user(), $registration);

        return back()
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
