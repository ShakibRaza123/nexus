<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'subject',
        'ip_address',
        'note',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault(['name' => 'System']);
    }

    // ── Convenience logger ────────────────────────────────────────────────────

    public static function record(string $action, ?string $subject = null, ?string $note = null): void
    {
        static::create([
            'user_id'    => auth()->id(),
            'action'     => $action,
            'subject'    => $subject,
            'ip_address' => request()->ip(),
            'note'       => $note,
        ]);
    }

    // ── Human-readable label ──────────────────────────────────────────────────

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'login'         => 'Signed in',
            'logout'        => 'Signed out',
            'created_user'  => 'Created user',
            'updated_user'  => 'Updated user',
            'deleted_user'  => 'Deleted user',
            'toggled_user'  => 'Toggled user status',
            'updated_profile'  => 'Updated own profile',
            'changed_password' => 'Changed password',
            default         => ucwords(str_replace('_', ' ', $this->action)),
        };
    }

    public function getActionColorAttribute(): string
    {
        return match ($this->action) {
            'login'         => 'badge-active',
            'created_user'  => 'badge-hr',
            'deleted_user'  => 'badge-inactive',
            'toggled_user'  => 'badge-accounts',
            default         => 'badge-employee',
        };
    }
}
