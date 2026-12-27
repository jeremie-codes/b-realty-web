<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentRepresentationRequest extends Model
{
    protected $fillable = [
        'request_type', 'status', 'client_id', 'agent_id',
        'client_name', 'client_email', 'client_phone',
        'invited_name', 'invited_phone', 'invited_email', 'invite_code',
        'client_confirmed_at', 'agent_confirmed_at', 'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'client_confirmed_at' => 'datetime',
            'agent_confirmed_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
