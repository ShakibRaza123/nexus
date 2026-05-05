<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quarter1 extends Model
{
    use HasFactory;

    protected $table = 'quarter1';
    
    protected $fillable = [
        'user_id',           // Employee ID
        'client_id',         // Client ID
        'category_id',       // Category ID
        'is_total',          // 1 = client row, 0 = category row
        
        // Projected/Target values (locked)
        'q1_nsr_projected',
        'apr_projected',
        'may_projected',
        'jun_projected',
        
        // Category-level actuals
        'apr_actual',
        'may_actual',
        'jun_actual',
        
        // CLIENT-LEVEL ACTUALS (NEW) ⭐
        'client_apr_actual',
        'client_may_actual',
        'client_jun_actual',
        
        // Status fields
        'ytd_actual',
        'status',
    ];

    /**
     * Cast attributes to proper types
     */
    protected $casts = [
        'q1_nsr_projected' => 'decimal:2',
        'apr_projected' => 'decimal:2',
        'apr_actual' => 'decimal:2',
        'may_projected' => 'decimal:2',
        'may_actual' => 'decimal:2',
        'jun_projected' => 'decimal:2',
        'jun_actual' => 'decimal:2',
        'client_apr_actual' => 'decimal:2',        // NEW ⭐
        'client_may_actual' => 'decimal:2',        // NEW ⭐
        'client_jun_actual' => 'decimal:2',        // NEW ⭐
        'ytd_actual' => 'decimal:2',
        'is_total' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * ────────────────────────────────────────────────────────────────
     * RELATIONSHIPS
     * ────────────────────────────────────────────────────────────────
     */

    /**
     * Get the client this quarter1 record belongs to
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the category this quarter1 record belongs to
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the user (employee) this quarter1 record belongs to
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ────────────────────────────────────────────────────────────────
     * QUERY SCOPES
     * ────────────────────────────────────────────────────────────────
     */

    /**
     * Scope: Get client-level rows (is_total = 1)
     */
    public function scopeClientRows($query)
    {
        return $query->where('is_total', 1);
    }

    /**
     * Scope: Get category-level rows (is_total = 0)
     */
    public function scopeCategoryRows($query)
    {
        return $query->where('is_total', 0);
    }

    /**
     * Scope: Get rows for a specific employee
     */
    public function scopeForEmployee($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Get updated rows
     */
    public function scopeUpdated($query)
    {
        return $query->where('status', 'updated');
    }
}