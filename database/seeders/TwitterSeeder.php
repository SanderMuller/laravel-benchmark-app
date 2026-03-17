<?php

namespace Database\Seeders;

use App\Enums\MediaType;
use App\Enums\ReactionType;
use App\Enums\TweetSource;
use App\Enums\TweetType;
use App\Enums\TweetVisibility;
use App\Models\Bookmark;
use App\Models\Follow;
use App\Models\Hashtag;
use App\Models\Reaction;
use App\Models\Tweet;
use App\Models\TweetAnalytics;
use App\Models\TweetMedia;
use App\Models\TwitterList;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TwitterSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating users...');
        $users = collect();
        for ($i = 0; $i < 50; $i++) {
            $users->push(User::create([
                'name' => fake()->name(),
                'handle' => fake()->unique()->userName(),
                'email' => fake()->unique()->safeEmail(),
                'password' => 'password',
                'bio' => fake()->sentence(10),
                'location' => fake()->city() . ', ' . fake()->country(),
                'website' => fake()->url(),
                'birth_date' => fake()->date(),
                'profile_settings' => [
                    'theme' => fake()->randomElement(['light', 'dark', 'auto']),
                    'font_size' => fake()->randomElement(['small', 'medium', 'large']),
                    'color_scheme' => fake()->hexColor(),
                    'autoplay_video' => fake()->boolean(),
                    'data_saver' => fake()->boolean(),
                    'accessibility' => [
                        'reduce_motion' => fake()->boolean(),
                        'high_contrast' => fake()->boolean(),
                    ],
                ],
                'notification_preferences' => [
                    'likes' => fake()->boolean(),
                    'retweets' => fake()->boolean(),
                    'replies' => fake()->boolean(),
                    'mentions' => fake()->boolean(),
                    'follows' => fake()->boolean(),
                    'direct_messages' => fake()->boolean(),
                    'email_digest' => fake()->randomElement(['daily', 'weekly', 'never']),
                    'push_enabled' => fake()->boolean(),
                ],
                'privacy_settings' => [
                    'protected_tweets' => fake()->boolean(20),
                    'allow_message_requests' => fake()->boolean(),
                    'show_location' => fake()->boolean(),
                    'allow_tagging' => fake()->randomElement(['everyone', 'followers', 'none']),
                    'hide_sensitive_content' => fake()->boolean(),
                    'muted_keywords' => fake()->words(3),
                ],
                'is_verified' => fake()->boolean(30),
            ]));
        }

        $this->command->info('Creating follows...');
        foreach ($users as $user) {
            $followings = $users->except($user->id)->random(rand(5, 20));
            foreach ($followings as $following) {
                Follow::create([
                    'follower_id' => $user->id,
                    'following_id' => $following->id,
                    'notification_settings' => [
                        'tweets' => fake()->boolean(),
                        'retweets' => fake()->boolean(),
                        'spaces' => fake()->boolean(),
                    ],
                    'is_muted' => fake()->boolean(10),
                ]);
            }
        }

        $this->command->info('Creating hashtags...');
        $hashtags = collect();
        $hashtagNames = ['laravel', 'php', 'webdev', 'coding', 'opensource', 'programming', 'devlife', 'techtwitter', 'buildinpublic', 'indiehacker', 'saas', 'startup', 'ai', 'machinelearning', 'javascript', 'typescript', 'react', 'vue', 'docker', 'devops'];
        foreach ($hashtagNames as $name) {
            $hashtags->push(Hashtag::create([
                'name' => $name,
                'trending_data' => [
                    'velocity' => fake()->randomFloat(2, 0, 100),
                    'peak_hour' => fake()->numberBetween(0, 23),
                    'sentiment_score' => fake()->randomFloat(2, -1, 1),
                ],
                'daily_usage_history' => collect(range(0, 29))->mapWithKeys(fn ($days) => [
                    Carbon::now()->subDays($days)->format('Y-m-d') => fake()->numberBetween(10, 5000),
                ])->toArray(),
                'is_trending' => fake()->boolean(30),
                'trending_since' => fake()->boolean(30) ? fake()->dateTimeBetween('-7 days') : null,
            ]));
        }

        $this->command->info('Creating tweets with analytics...');
        $tweets = collect();
        for ($i = 0; $i < 500; $i++) {
            $type = fake()->randomElement(TweetType::cases());
            $createdAt = fake()->dateTimeBetween('-90 days');

            $tweet = Tweet::create([
                'user_id' => $users->random()->id,
                'content' => fake()->realText(fake()->numberBetween(20, 280)),
                'type' => $type,
                'visibility' => fake()->randomElement(TweetVisibility::cases()),
                'source' => fake()->randomElement(TweetSource::cases()),
                'language' => fake()->randomElement(['en', 'nl', 'de', 'fr', 'es']),
                'metadata' => [
                    'client_name' => fake()->randomElement(['Twitter Web App', 'Twitter for iPhone', 'Twitter for Android', 'TweetDeck']),
                    'client_url' => fake()->url(),
                ],
                'entities' => [
                    'urls' => fake()->boolean(40) ? [
                        [
                            'url' => fake()->url(),
                            'expanded_url' => fake()->url(),
                            'display_url' => fake()->domainName(),
                            'start' => 0,
                            'end' => 23,
                        ],
                    ] : [],
                    'mentions' => fake()->boolean(30) ? [
                        [
                            'username' => $users->random()->handle,
                            'user_id' => (string) $users->random()->id,
                            'start' => 0,
                            'end' => 10,
                        ],
                    ] : [],
                ],
                'is_pinned' => fake()->boolean(5),
                'is_sensitive' => fake()->boolean(10),
                'is_edited' => fake()->boolean(15),
                'edited_at' => fake()->boolean(15) ? fake()->dateTimeBetween($createdAt) : null,
                'conversation_id' => (string) fake()->numberBetween(1000000, 9999999),
                'external_id' => (string) fake()->unique()->numberBetween(100000000, 999999999),
                'originally_posted_at' => $createdAt,
                'reply_count' => fake()->numberBetween(0, 500),
                'retweet_count' => fake()->numberBetween(0, 1000),
                'like_count' => fake()->numberBetween(0, 5000),
                'quote_count' => fake()->numberBetween(0, 200),
                'bookmark_count' => fake()->numberBetween(0, 100),
                'impression_count' => fake()->numberBetween(100, 500000),
                'created_at' => $createdAt,
            ]);

            // Attach random hashtags
            $tweet->hashtags()->attach(
                $hashtags->random(rand(0, 3))->pluck('id')
            );

            // Add media to ~30% of tweets
            if (fake()->boolean(30)) {
                $mediaCount = fake()->numberBetween(1, 4);
                for ($m = 0; $m < $mediaCount; $m++) {
                    $mediaType = fake()->randomElement(MediaType::cases());
                    TweetMedia::create([
                        'tweet_id' => $tweet->id,
                        'type' => $mediaType,
                        'url' => fake()->imageUrl(),
                        'thumbnail_url' => fake()->imageUrl(150, 150),
                        'alt_text' => fake()->sentence(),
                        'width' => fake()->randomElement([1920, 1280, 1080, 800]),
                        'height' => fake()->randomElement([1080, 720, 1080, 600]),
                        'duration_ms' => $mediaType === MediaType::Video ? fake()->numberBetween(1000, 120000) : null,
                        'file_size' => fake()->numberBetween(50000, 10000000),
                        'content_type' => match ($mediaType) {
                            MediaType::Image => 'image/jpeg',
                            MediaType::Video => 'video/mp4',
                            MediaType::Gif => 'image/gif',
                            MediaType::Audio => 'audio/mp3',
                        },
                        'processing_info' => [
                            'state' => 'succeeded',
                            'progress_percent' => 100,
                        ],
                        'video_variants' => $mediaType === MediaType::Video ? [
                            ['bitrate' => 2176000, 'content_type' => 'video/mp4', 'url' => fake()->url()],
                            ['bitrate' => 832000, 'content_type' => 'video/mp4', 'url' => fake()->url()],
                            ['bitrate' => 256000, 'content_type' => 'video/mp4', 'url' => fake()->url()],
                        ] : null,
                        'is_processed' => true,
                    ]);
                }
            }

            // Add analytics (daily breakdown for last 7 days)
            $analyticsDays = fake()->numberBetween(3, 14);
            for ($d = 0; $d < $analyticsDays; $d++) {
                $impressions = fake()->numberBetween(100, 50000);
                $engagements = (int) ($impressions * fake()->randomFloat(4, 0.01, 0.15));

                TweetAnalytics::create([
                    'tweet_id' => $tweet->id,
                    'date' => Carbon::parse($createdAt)->addDays($d),
                    'impressions' => $impressions,
                    'engagements' => $engagements,
                    'detail_expands' => fake()->numberBetween(0, $engagements),
                    'link_clicks' => fake()->numberBetween(0, (int) ($engagements * 0.3)),
                    'profile_clicks' => fake()->numberBetween(0, (int) ($engagements * 0.2)),
                    'media_views' => fake()->numberBetween(0, (int) ($impressions * 0.5)),
                    'media_engagements' => fake()->numberBetween(0, (int) ($engagements * 0.4)),
                    'hashtag_clicks' => fake()->numberBetween(0, (int) ($engagements * 0.1)),
                    'url_clicks' => fake()->numberBetween(0, (int) ($engagements * 0.15)),
                    'user_follows' => fake()->numberBetween(0, 10),
                    'email_tweet' => fake()->numberBetween(0, 5),
                    'engagement_rate' => $impressions > 0 ? round($engagements / $impressions * 100, 4) : 0,
                    'audience_demographics' => [
                        'age_ranges' => [
                            ['range' => '18-24', 'percentage' => fake()->randomFloat(1, 10, 30)],
                            ['range' => '25-34', 'percentage' => fake()->randomFloat(1, 20, 40)],
                            ['range' => '35-44', 'percentage' => fake()->randomFloat(1, 10, 25)],
                            ['range' => '45-54', 'percentage' => fake()->randomFloat(1, 5, 15)],
                            ['range' => '55+', 'percentage' => fake()->randomFloat(1, 2, 10)],
                        ],
                        'gender' => [
                            'male' => fake()->randomFloat(1, 40, 70),
                            'female' => fake()->randomFloat(1, 25, 50),
                            'other' => fake()->randomFloat(1, 1, 10),
                        ],
                    ],
                    'reach_by_country' => [
                        ['country_code' => 'US', 'impressions' => fake()->numberBetween(50, 20000), 'percentage' => fake()->randomFloat(1, 30, 60)],
                        ['country_code' => 'GB', 'impressions' => fake()->numberBetween(10, 5000), 'percentage' => fake()->randomFloat(1, 5, 20)],
                        ['country_code' => 'NL', 'impressions' => fake()->numberBetween(5, 3000), 'percentage' => fake()->randomFloat(1, 3, 15)],
                        ['country_code' => 'DE', 'impressions' => fake()->numberBetween(5, 2000), 'percentage' => fake()->randomFloat(1, 2, 10)],
                    ],
                    'device_breakdown' => [
                        'desktop' => fake()->randomFloat(1, 20, 40),
                        'mobile' => fake()->randomFloat(1, 45, 70),
                        'tablet' => fake()->randomFloat(1, 5, 15),
                    ],
                    'hourly_impressions' => collect(range(0, 23))->map(fn () => fake()->numberBetween(0, (int) ($impressions / 6)))->toArray(),
                    'referral_sources' => [
                        ['source' => 'timeline', 'count' => fake()->numberBetween(50, 10000), 'percentage' => fake()->randomFloat(1, 40, 70)],
                        ['source' => 'search', 'count' => fake()->numberBetween(10, 2000), 'percentage' => fake()->randomFloat(1, 5, 20)],
                        ['source' => 'profile', 'count' => fake()->numberBetween(5, 1000), 'percentage' => fake()->randomFloat(1, 3, 15)],
                    ],
                ]);
            }

            $tweets->push($tweet);
        }

        // Set some reply/quote relationships
        $this->command->info('Setting tweet relationships...');
        $tweets->shuffle()->take(100)->each(function ($tweet) use ($tweets) {
            $other = $tweets->except($tweet->id)->random();
            $tweet->update(['parent_id' => $other->id, 'type' => TweetType::Reply]);
        });

        $tweets->shuffle()->take(50)->each(function ($tweet) use ($tweets) {
            $other = $tweets->except($tweet->id)->random();
            $tweet->update(['quoted_tweet_id' => $other->id, 'type' => TweetType::Quote]);
        });

        $this->command->info('Creating reactions...');
        foreach ($tweets->random(300) as $tweet) {
            $reactors = $users->random(rand(1, 15));
            foreach ($reactors as $reactor) {
                Reaction::create([
                    'user_id' => $reactor->id,
                    'tweet_id' => $tweet->id,
                    'type' => fake()->randomElement(ReactionType::cases()),
                ]);
            }
        }

        $this->command->info('Creating bookmarks...');
        foreach ($users->random(20) as $user) {
            foreach ($tweets->random(rand(5, 30)) as $tweet) {
                Bookmark::create([
                    'user_id' => $user->id,
                    'tweet_id' => $tweet->id,
                    'folder' => fake()->optional()->randomElement(['Tech', 'Inspiration', 'Read Later', 'Tutorials']),
                    'note' => fake()->optional()->sentence(),
                ]);
            }
        }

        $this->command->info('Creating lists...');
        foreach ($users->random(10) as $user) {
            $list = TwitterList::create([
                'user_id' => $user->id,
                'name' => fake()->words(3, true),
                'description' => fake()->sentence(),
                'visibility' => fake()->randomElement(TweetVisibility::cases()),
                'settings' => [
                    'show_retweets' => fake()->boolean(),
                    'show_replies' => fake()->boolean(),
                    'pin_to_home' => fake()->boolean(),
                ],
            ]);
            $list->members()->attach($users->random(rand(3, 15))->pluck('id'));
        }

        $this->command->info('Seeding complete!');
    }
}
