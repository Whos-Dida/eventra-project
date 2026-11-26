<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EventParticipantsExport implements FromQuery, WithHeadings, WithMapping
{
    /**
     * Create a new class instance.
     */
    public function __construct(public Event $event) {}

    public function query()
    {
        return $this->event->registrations()
            ->with(['participant:id,name,email,phone'])
            ->orderBy('registered_at');
    }

    public function headings(): array
    {
        return ['Nama Peserta', 'Email', 'Nomor Telepon', 'Status', 'Tanggal Pendaftaran'];
    }

    public function map($registration): array
    {
        return [
            $registration->participant->name,
            $registration->participant->email,
            $registration->participant->phone,
            $registration->status,
            $registration->registered_at?->translatedFormat('d M Y H:i'),
        ];
    }
}
