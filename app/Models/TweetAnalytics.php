<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TweetAnalytics extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'impressions' => 'integer',
            'engagements' => 'integer',
            'detail_expands' => 'integer',
            'link_clicks' => 'integer',
            'profile_clicks' => 'integer',
            'media_views' => 'integer',
            'media_engagements' => 'integer',
            'hashtag_clicks' => 'integer',
            'url_clicks' => 'integer',
            'user_follows' => 'integer',
            'email_tweet' => 'integer',
            'engagement_rate' => 'decimal:4',
            'audience_demographics' => 'encrypted:array',
            'reach_by_country' => 'array',
            'device_breakdown' => 'array',
            'hourly_impressions' => 'array',
            'referral_sources' => 'array',
        ];
    }

    public function tweet(): BelongsTo
    {
        return $this->belongsTo(Tweet::class);
    }
}
