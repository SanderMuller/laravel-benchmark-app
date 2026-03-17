<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('handle')->unique()->after('name');
            $table->text('bio')->nullable()->after('handle');
            $table->string('location')->nullable();
            $table->string('website')->nullable();
            $table->date('birth_date')->nullable();
            $table->json('profile_settings')->nullable();
            $table->json('notification_preferences')->nullable();
            $table->json('privacy_settings')->nullable();
            $table->string('profile_image_url')->nullable();
            $table->string('banner_image_url')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_suspended')->default(false);
            $table->timestamp('suspended_at')->nullable();
            $table->string('suspension_reason')->nullable();
            $table->unsignedInteger('followers_count')->default(0);
            $table->unsignedInteger('following_count')->default(0);
            $table->unsignedInteger('tweets_count')->default(0);
        });

        Schema::create('tweets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('tweets')->nullOnDelete();
            $table->foreignId('quoted_tweet_id')->nullable()->constrained('tweets')->nullOnDelete();
            $table->foreignId('retweeted_tweet_id')->nullable()->constrained('tweets')->nullOnDelete();
            $table->text('content')->nullable();
            $table->string('type')->default('text');
            $table->string('visibility')->default('public');
            $table->string('source')->default('web');
            $table->string('language', 10)->nullable();
            $table->json('metadata')->nullable();
            $table->json('entities')->nullable();
            $table->json('poll_options')->nullable();
            $table->timestamp('poll_ends_at')->nullable();
            $table->json('geo_location')->nullable();
            $table->string('place_id')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_sensitive')->default(false);
            $table->boolean('is_edited')->default(false);
            $table->timestamp('edited_at')->nullable();
            $table->string('conversation_id')->nullable()->index();
            $table->string('external_id')->nullable()->index();
            $table->timestamp('originally_posted_at')->nullable();
            $table->unsignedInteger('reply_count')->default(0);
            $table->unsignedInteger('retweet_count')->default(0);
            $table->unsignedInteger('like_count')->default(0);
            $table->unsignedInteger('quote_count')->default(0);
            $table->unsignedInteger('bookmark_count')->default(0);
            $table->unsignedInteger('impression_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tweet_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedInteger('impressions')->default(0);
            $table->unsignedInteger('engagements')->default(0);
            $table->unsignedInteger('detail_expands')->default(0);
            $table->unsignedInteger('link_clicks')->default(0);
            $table->unsignedInteger('profile_clicks')->default(0);
            $table->unsignedInteger('media_views')->default(0);
            $table->unsignedInteger('media_engagements')->default(0);
            $table->unsignedInteger('hashtag_clicks')->default(0);
            $table->unsignedInteger('url_clicks')->default(0);
            $table->unsignedInteger('user_follows')->default(0);
            $table->unsignedInteger('email_tweet')->default(0);
            $table->decimal('engagement_rate', 8, 4)->default(0);
            $table->json('audience_demographics')->nullable();
            $table->json('reach_by_country')->nullable();
            $table->json('device_breakdown')->nullable();
            $table->json('hourly_impressions')->nullable();
            $table->json('referral_sources')->nullable();
            $table->timestamps();

            $table->unique(['tweet_id', 'date']);
        });

        Schema::create('tweet_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('url');
            $table->string('thumbnail_url')->nullable();
            $table->string('alt_text')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('content_type')->nullable();
            $table->json('processing_info')->nullable();
            $table->json('video_variants')->nullable();
            $table->decimal('aspect_ratio', 8, 4)->nullable();
            $table->boolean('is_processed')->default(false);
            $table->timestamps();
        });

        Schema::create('hashtags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('usage_count')->default(0);
            $table->json('trending_data')->nullable();
            $table->json('daily_usage_history')->nullable();
            $table->boolean('is_trending')->default(false);
            $table->timestamp('trending_since')->nullable();
            $table->timestamps();
        });

        Schema::create('hashtag_tweet', function (Blueprint $table) {
            $table->foreignId('hashtag_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->primary(['hashtag_id', 'tweet_id']);
        });

        Schema::create('reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('like');
            $table->timestamps();

            $table->unique(['user_id', 'tweet_id']);
        });

        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('following_id')->constrained('users')->cascadeOnDelete();
            $table->json('notification_settings')->nullable();
            $table->boolean('is_muted')->default(false);
            $table->timestamps();

            $table->unique(['follower_id', 'following_id']);
        });

        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->string('folder')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tweet_id']);
        });

        Schema::create('lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('visibility')->default('private');
            $table->string('banner_url')->nullable();
            $table->json('settings')->nullable();
            $table->unsignedInteger('member_count')->default(0);
            $table->unsignedInteger('subscriber_count')->default(0);
            $table->timestamps();
        });

        Schema::create('list_members', function (Blueprint $table) {
            $table->foreignId('list_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['list_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_members');
        Schema::dropIfExists('lists');
        Schema::dropIfExists('bookmarks');
        Schema::dropIfExists('follows');
        Schema::dropIfExists('reactions');
        Schema::dropIfExists('hashtag_tweet');
        Schema::dropIfExists('hashtags');
        Schema::dropIfExists('tweet_media');
        Schema::dropIfExists('tweet_analytics');
        Schema::dropIfExists('tweets');
    }
};
