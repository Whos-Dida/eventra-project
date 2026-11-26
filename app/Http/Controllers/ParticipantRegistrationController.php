<?php

namespace App\Http\Controllers;

use App\Mail\TicketIssued;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Registration;
use App\Services\RegistrationService;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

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
                'status' => 'sending',
                'attempts' => 1,
            ]);

            try {
                Mail::to($registration->participant)->send(new TicketIssued($ticket, $rawToken));
                $emailLog->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            } catch (TransportExceptionInterface $exception) {
                $emailLog->update([
                    'status' => 'failed',
                    'error_message' => $exception->getMessage(),
                ]);
            }
        }

        $message = $registration->status === 'waitlisted'
            ? 'Acara telah penuh. Anda ditempatkan dalam daftar tunggu.'
            : 'Pendaftaran berhasil dikonfirmasi.';

        $redirect = to_route('events.show', ['slug' => $event->slug])
            ->with('success', $message);

        if (isset($emailLog) && $emailLog->status === 'failed') {
            return $redirect->with('warning', 'Email tiket gagal dikirim. Tiket tetap tersedia di menu Tiket Saya.');
        }

        return $redirect;
    }

    public function destroy(Request $request, Registration $registration, RegistrationService $service): RedirectResponse
    {
        $service->cancel($request->user(), $registration);

        return back()
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
