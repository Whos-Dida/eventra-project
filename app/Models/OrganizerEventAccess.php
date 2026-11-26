<?php

namespace App\Models;

use Database\Factories\OrganizerEventAccessFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizerEventAccess extends Model
{
    /** @use HasFactory<OrganizerEventAccessFactory> */
    use HasFactory;

    protected $table = 'organizer_event_access';

    protected $fillable = [
        'organizer_id', 'event_id', 'granted_by', 'invitation_token_hash',
        'invitation_expires_at', 'invitation_used_at', 'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'invitation_expires_at' => 'datetime',
            'invitation_used_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }
}
