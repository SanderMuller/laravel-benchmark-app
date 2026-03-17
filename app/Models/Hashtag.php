<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Hashtag extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'usage_count' => 'integer',
            'trending_data' => 'array',
            'daily_usage_history' => 'encrypted:array',
            'is_trending' => 'boolean',
            'trending_since' => 'datetime',
        ];
    }

    public function tweets(): BelongsToMany
    {
        return $this->belongsToMany(Tweet::class);
    }
}
