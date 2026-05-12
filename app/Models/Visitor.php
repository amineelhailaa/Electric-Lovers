<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visitor extends Model
{
    protected $fillable = [
        'visitor_id',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'browser_version',
        'os',
        'os_version',
        'country',
        'city',
        'language',
        'referrer_url',
        'referrer_source',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'is_returning',
        'first_visit_at',
        'last_visit_at',
    ];

    protected function casts(): array
    {
        return [
            'is_returning' => 'boolean',
            'first_visit_at' => 'datetime',
            'last_visit_at' => 'datetime',
        ];
    }

    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class, 'visitor_id', 'visitor_id');
    }

    // ── Scopes ──

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeDateRange($query, $from, $to)
    {
        return $query->whereDate('created_at', '>=', $from)
                     ->whereDate('created_at', '<=', $to);
    }

    public function scopeUnique($query)
    {
        return $query->distinct('visitor_id');
    }

    public function scopeReturning($query)
    {
        return $query->where('is_returning', true);
    }
}
