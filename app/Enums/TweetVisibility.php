<?php

namespace App\Enums;

enum TweetVisibility: string
{
    case Public = 'public';
    case FollowersOnly = 'followers_only';
    case MentionedOnly = 'mentioned_only';
    case Private = 'private';
}
