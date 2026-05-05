<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'employee_id',
        'department',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    // ── Role helpers ──────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isHR(): bool
    {
        return $this->role === 'hr';
    }

    public function isAccounts(): bool
    {
        return $this->role === 'accounts';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin'     => 'Administrator',
            'hr'        => 'HR Manager',
            'accounts'  => 'Accounts',
            'employee'  => 'Employee',
            default     => ucfirst($this->role),
        };
    }

    public function getRoleBadgeColorAttribute(): string
    {
        return match ($this->role) {
            'admin'     => 'badge-admin',
            'hr'        => 'badge-hr',
            'accounts'  => 'badge-accounts',
            'employee'  => 'badge-employee',
            default     => 'badge-employee',
        };
    }

    public function quarter1()
{
    return $this->hasMany(\App\Models\Quarter1::class);
}
}