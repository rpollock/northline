<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageView extends Model
{
    protected $fillable = [
        'session_id',
        'visitor_hash',
        'path',
        'full_url',
        'referrer',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'device',
        'browser',
        'viewed_at',
        'visitor_id',
        'synced_to_catalogue_at',
    ];

    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
            'synced_to_catalogue_at' => 'datetime',
        ];
    }
}
