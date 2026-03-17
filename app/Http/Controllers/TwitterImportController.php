<?php

namespace App\Http\Controllers;

use App\Http\Requests\TwitterImportRequest;
use App\Models\Hashtag;
use App\Models\Tweet;
use App\Models\TweetAnalytics;
use App\Models\TweetMedia;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TwitterImportController extends Controller
{
    public function __invoke(TwitterImportRequest $request)
    {
        $validated = $request->validated();
        $user = User::firstOrFail();

        $imported = DB::transaction(function () use ($validated, $user) {
            $tweetMap = [];
            $imported = 0;

            foreach ($validated['tweets'] as $tweetData) {
                $tweet = Tweet::create([
                    'user_id' => $user->id,
                    'content' => $tweetData['content'] ?? null,
                    'type' => $tweetData['type'],
                    'visibility' => $tweetData['visibility'],
                    'source' => $tweetData['source'],
                    'language' => $tweetData['language'] ?? null,
                    'external_id' => $tweetData['external_id'],
                    'is_sensitive' => $tweetData['is_sensitive'],
                    'conversation_id' => $tweetData['conversation_id'] ?? null,
                    'originally_posted_at' => $tweetData['created_at'],
                    'metadata' => $tweetData['metadata'] ?? null,
                    'entities' => $tweetData['entities'] ?? null,
                    'poll_options' => isset($tweetData['poll']) ? $tweetData['poll']['options'] : null,
                    'poll_ends_at' => isset($tweetData['poll']) ? $tweetData['poll']['end_datetime'] : null,
                    'geo_location' => $tweetData['geo'] ?? null,
                    'reply_count' => $tweetData['engagement']['reply_count'],
                    'retweet_count' => $tweetData['engagement']['retweet_count'],
                    'like_count' => $tweetData['engagement']['like_count'],
                    'quote_count' => $tweetData['engagement']['quote_count'],
                    'bookmark_count' => $tweetData['engagement']['bookmark_count'],
                    'impression_count' => $tweetData['engagement']['impression_count'],
                ]);

                $tweetMap[$tweetData['external_id']] = $tweet;

                if (!empty($tweetData['media'])) {
                    foreach ($tweetData['media'] as $mediaData) {
                        TweetMedia::create([
                            'tweet_id' => $tweet->id,
                            'type' => $mediaData['type'],
                            'url' => $mediaData['url'],
                            'thumbnail_url' => $mediaData['thumbnail_url'] ?? null,
                            'alt_text' => $mediaData['alt_text'] ?? null,
                            'width' => $mediaData['width'],
                            'height' => $mediaData['height'],
                            'duration_ms' => $mediaData['duration_ms'] ?? null,
                            'file_size' => $mediaData['file_size'],
                            'content_type' => $mediaData['content_type'],
                            'processing_info' => $mediaData['processing_info'] ?? null,
                            'video_variants' => $mediaData['video_variants'] ?? null,
                        ]);
                    }
                }

                if (!empty($tweetData['analytics'])) {
                    foreach ($tweetData['analytics'] as $analyticsData) {
                        TweetAnalytics::create([
                            'tweet_id' => $tweet->id,
                            'date' => $analyticsData['date'],
                            'impressions' => $analyticsData['impressions'],
                            'engagements' => $analyticsData['engagements'],
                            'detail_expands' => $analyticsData['detail_expands'],
                            'link_clicks' => $analyticsData['link_clicks'],
                            'profile_clicks' => $analyticsData['profile_clicks'],
                            'media_views' => $analyticsData['media_views'],
                            'media_engagements' => $analyticsData['media_engagements'],
                            'hashtag_clicks' => $analyticsData['hashtag_clicks'],
                            'url_clicks' => $analyticsData['url_clicks'],
                            'user_follows' => $analyticsData['user_follows'],
                            'engagement_rate' => $analyticsData['engagement_rate'],
                            'audience_demographics' => $analyticsData['audience_demographics'] ?? null,
                            'reach_by_country' => $analyticsData['reach_by_country'] ?? null,
                            'device_breakdown' => $analyticsData['device_breakdown'] ?? null,
                            'hourly_impressions' => $analyticsData['hourly_impressions'] ?? null,
                            'referral_sources' => $analyticsData['referral_sources'] ?? null,
                        ]);
                    }
                }

                if (!empty($tweetData['entities']['hashtags'])) {
                    foreach ($tweetData['entities']['hashtags'] as $hashtagData) {
                        $hashtag = Hashtag::firstOrCreate(
                            ['name' => strtolower($hashtagData['tag'])],
                        );
                        $hashtag->increment('usage_count');
                        $tweet->hashtags()->attach($hashtag);
                    }
                }

                $imported++;
            }

            // Resolve reply/quote/retweet references
            foreach ($validated['tweets'] as $tweetData) {
                $tweet = $tweetMap[$tweetData['external_id']];
                $updates = [];

                if (!empty($tweetData['in_reply_to_external_id']) && isset($tweetMap[$tweetData['in_reply_to_external_id']])) {
                    $updates['parent_id'] = $tweetMap[$tweetData['in_reply_to_external_id']]->id;
                }
                if (!empty($tweetData['quoted_external_id']) && isset($tweetMap[$tweetData['quoted_external_id']])) {
                    $updates['quoted_tweet_id'] = $tweetMap[$tweetData['quoted_external_id']]->id;
                }
                if (!empty($tweetData['retweeted_external_id']) && isset($tweetMap[$tweetData['retweeted_external_id']])) {
                    $updates['retweeted_tweet_id'] = $tweetMap[$tweetData['retweeted_external_id']]->id;
                }

                if ($updates) {
                    $tweet->update($updates);
                }
            }

            $user->increment('tweets_count', $imported);

            return $imported;
        });

        return response()->json([
            'message' => "Successfully imported {$imported} tweets",
            'imported_count' => $imported,
        ]);
    }
}
