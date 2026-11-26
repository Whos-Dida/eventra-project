<x-mail::message>
# Tiket Anda Sudah Siap

Halo, **{{ $ticket->registration->participant->name }}**.

Pendaftaran Anda untuk acara berikut telah dikonfirmasi:

**{{ $ticket->registration->event->title }}**

- Tanggal: {{ $ticket->registration->event->starts_at->translatedFormat('l, d M Y • H:i') }}
- Lokasi: {{ $ticket->registration->event->location }}
- Kode tiket: {{ $ticket->ticket_code }}

Email ini dilengkapi:
- QR tiket dalam format PNG.
- Tiket digital dalam format PDF.

<x-mail::button :url="route('participant.tickets.show', $ticket)">
Lihat Tiket Digital
</x-mail::button>

Simpan tiket ini dan tunjukkan saat proses check-in.

Terima kasih,<br>
**Tim EVENTRA**
</x-mail::message>
