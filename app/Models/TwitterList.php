<?php

namespace App\Models;

use App\Enums\TweetVisibility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TwitterList extends Model
{
    protected $table = 'lists';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'visibility' => TweetVisibility::class,
            'settings' => 'encrypted:array',
            'member_count' => 'integer',
            'subscriber_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'list_members', 'list_id')->withTimestamps();
    }
}
