<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'handle', 'email', 'password', 'bio', 'location', 'website', 'birth_date', 'profile_settings', 'notification_preferences', 'privacy_settings', 'profile_image_url', 'banner_image_url'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'profile_settings' => 'encrypted:array',
            'notification_preferences' => 'encrypted:array',
            'privacy_settings' => 'encrypted:array',
            'is_verified' => 'boolean',
            'is_suspended' => 'boolean',
            'suspended_at' => 'datetime',
            'followers_count' => 'integer',
            'following_count' => 'integer',
            'tweets_count' => 'integer',
        ];
    }

    public function tweets(): HasMany
    {
        return $this->hasMany(Tweet::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function lists(): HasMany
    {
        return $this->hasMany(TwitterList::class);
    }
}
