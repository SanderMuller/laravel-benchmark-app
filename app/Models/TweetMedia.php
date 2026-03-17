<?php

namespace App\Models;

use App\Enums\MediaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TweetMedia extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'type' => MediaType::class,
            'width' => 'integer',
            'height' => 'integer',
            'duration_ms' => 'integer',
            'file_size' => 'integer',
            'processing_info' => 'array',
            'video_variants' => 'encrypted:array',
            'aspect_ratio' => 'decimal:4',
            'is_processed' => 'boolean',
        ];
    }

    public function tweet(): BelongsTo
    {
        return $this->belongsTo(Tweet::class);
    }
}
