<?php

namespace App\Models;

use App\Enums\TweetSource;
use App\Enums\TweetType;
use App\Enums\TweetVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tweet extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'type' => TweetType::class,
            'visibility' => TweetVisibility::class,
            'source' => TweetSource::class,
            'metadata' => 'encrypted:array',
            'entities' => 'array',
            'poll_options' => 'array',
            'poll_ends_at' => 'datetime',
            'geo_location' => 'array',
            'is_pinned' => 'boolean',
            'is_sensitive' => 'boolean',
            'is_edited' => 'boolean',
            'edited_at' => 'datetime',
            'originally_posted_at' => 'datetime',
            'reply_count' => 'integer',
            'retweet_count' => 'integer',
            'like_count' => 'integer',
            'quote_count' => 'integer',
            'bookmark_count' => 'integer',
            'impression_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Tweet::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Tweet::class, 'parent_id');
    }

    public function quotedTweet(): BelongsTo
    {
        return $this->belongsTo(Tweet::class, 'quoted_tweet_id');
    }

    public function retweetedTweet(): BelongsTo
    {
        return $this->belongsTo(Tweet::class, 'retweeted_tweet_id');
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(TweetAnalytics::class);
    }

    public function latestAnalytics(): HasOne
    {
        return $this->hasOne(TweetAnalytics::class)->latestOfMany('date');
    }

    public function media(): HasMany
    {
        return $this->hasMany(TweetMedia::class);
    }

    public function hashtags(): BelongsToMany
    {
        return $this->belongsToMany(Hashtag::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }
}
