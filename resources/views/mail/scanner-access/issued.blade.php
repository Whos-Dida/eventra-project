<x-mail::message>
# Undangan Akses Scanner

Halo, **{{ $access->organizer->name }}**.

Anda menerima izin untuk menggunakan scanner check-in pada acara:

**{{ $access->event->title }}**

Undangan ini berlaku hingga {{ $access->invitation_expires_at->translatedFormat('d M Y • H:i') }} dan hanya dapat digunakan sekali.

<x-mail::button :url="$activationUrl">
Aktifkan Akses Scanner
</x-mail::button>

Jika Anda tidak mengenali undangan ini, abaikan email tersebut.

Terima kasih,<br>
**Tim EVENTRA**
</x-mail::message>
