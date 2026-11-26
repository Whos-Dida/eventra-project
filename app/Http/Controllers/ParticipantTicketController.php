<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\QRCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ParticipantTicketController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = Ticket::query()
            ->whereHas('registration', fn ($query) => $query->where('participant_id', $request->user()->id))
            ->with(['registration.event:id,title,location,starts_at,ends_at', 'registration.participant:id,name'])
            ->latest('issued_at')
            ->paginate(12);

        return view('participant.tickets.index', compact('tickets'));
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $this->ensureOwner($request, $ticket);
        $ticket->load(['registration.event', 'registration.participant']);

        return view('participant.tickets.show', compact('ticket'));
    }

    public function qr(Request $request, Ticket $ticket, QRCodeService $qrCodes): Response
    {
        $this->ensureOwner($request, $ticket);
        $ticket->load('registration.event');

        $url = route('tickets.verify', ['token' => $ticket->token_hash]);

        return response($qrCodes->pngForUrl($url), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function pdf(Request $request, Ticket $ticket, QRCodeService $qrCodes): Response
    {
        $this->ensureOwner($request, $ticket);
        $ticket->load(['registration.event', 'registration.participant']);

        $url = route('tickets.verify', ['token' => $ticket->token_hash]);
        $qrDataUri = 'data:image/png;base64,'.base64_encode($qrCodes->pngForUrl($url, 240));

        $pdf = Pdf::loadView('tickets.pdf', [
            'ticket' => $ticket,
            'qrDataUri' => $qrDataUri,
        ]);

        return $pdf->download('tiket-'.$ticket->ticket_code.'.pdf');
    }

    private function ensureOwner(Request $request, Ticket $ticket): void
    {
        abort_unless(
            $ticket->registration()->where('participant_id', $request->user()->id)->exists(),
            403,
            'Anda tidak memiliki izin untuk mengakses tiket ini.',
        );
    }
}
