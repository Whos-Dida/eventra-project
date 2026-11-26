<?php

namespace App\Models;

use Database\Factories\CheckinFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Checkin extends Model
{
    /** @use HasFactory<CheckinFactory> */
    use HasFactory;

    protected $fillable = ['ticket_id', 'event_id', 'organizer_id', 'checked_in_at', 'method', 'result'];

    protected function casts(): array
    {
        return ['checked_in_at' => 'datetime'];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }
}
