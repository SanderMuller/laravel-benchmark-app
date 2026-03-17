<?php

namespace App\Enums;

enum TweetType: string
{
    case Text = 'text';
    case Reply = 'reply';
    case Retweet = 'retweet';
    case Quote = 'quote';
    case Thread = 'thread';
    case Poll = 'poll';
}
