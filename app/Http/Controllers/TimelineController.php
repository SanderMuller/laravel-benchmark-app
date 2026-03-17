<?php

namespace App\Http\Controllers;

use App\Models\Tweet;

class TimelineController extends Controller
{
    public function __invoke()
    {
        $tweets = Tweet::with([
            'user',
            'media',
            'hashtags',
            'latestAnalytics',
            'parent.user',
            'quotedTweet.user',
            'quotedTweet.media',
            'reactions',
        ])
            ->withCount(['replies', 'reactions'])
            ->latest()
            ->paginate(50);

        return response()->json($tweets);
    }
}
