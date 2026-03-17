<?php

namespace App\Http\Requests;

use App\Enums\MediaType;
use App\Enums\TweetSource;
use App\Enums\TweetType;
use App\Enums\TweetVisibility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TwitterImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Import metadata
            'export_version' => ['required', 'string', 'in:1.0,2.0,3.0'],
            'export_date' => ['required', 'date', 'before_or_equal:now'],
            'account_id' => ['required', 'string', 'max:50'],
            'account_handle' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z0-9_]+$/'],
            'import_options' => ['required', 'array'],
            'import_options.include_retweets' => ['required', 'boolean'],
            'import_options.include_replies' => ['required', 'boolean'],
            'import_options.include_media' => ['required', 'boolean'],
            'import_options.include_analytics' => ['required', 'boolean'],
            'import_options.include_polls' => ['required', 'boolean'],
            'import_options.date_range' => ['sometimes', 'array'],
            'import_options.date_range.from' => ['required_with:import_options.date_range', 'date'],
            'import_options.date_range.to' => ['required_with:import_options.date_range', 'date', 'after:import_options.date_range.from'],
            'import_options.merge_strategy' => ['required', Rule::in(['skip', 'overwrite', 'merge'])],

            // Tweets array
            'tweets' => ['required', 'array', 'min:1', 'max:5000'],
            'tweets.*.external_id' => ['required', 'string', 'max:50', 'distinct'],
            'tweets.*.content' => ['nullable', 'string', 'max:280'],
            'tweets.*.type' => ['required', Rule::enum(TweetType::class)],
            'tweets.*.visibility' => ['required', Rule::enum(TweetVisibility::class)],
            'tweets.*.source' => ['required', Rule::enum(TweetSource::class)],
            'tweets.*.language' => ['nullable', 'string', 'size:2'],
            'tweets.*.created_at' => ['required', 'date', 'before_or_equal:now'],
            'tweets.*.is_sensitive' => ['required', 'boolean'],
            'tweets.*.conversation_id' => ['nullable', 'string', 'max:50'],

            // Tweet metadata
            'tweets.*.metadata' => ['nullable', 'array'],
            'tweets.*.metadata.client_name' => ['nullable', 'string', 'max:100'],
            'tweets.*.metadata.client_url' => ['nullable', 'url:http,https', 'max:500'],
            'tweets.*.metadata.in_reply_to_user_id' => ['nullable', 'string', 'max:50'],
            'tweets.*.metadata.in_reply_to_screen_name' => ['nullable', 'string', 'max:15'],
            'tweets.*.metadata.in_reply_to_status_id' => ['nullable', 'string', 'max:50'],

            // Tweet entities
            'tweets.*.entities' => ['nullable', 'array'],
            'tweets.*.entities.urls' => ['nullable', 'array'],
            'tweets.*.entities.urls.*.url' => ['required', 'url:http,https'],
            'tweets.*.entities.urls.*.expanded_url' => ['required', 'url:http,https', 'max:2000'],
            'tweets.*.entities.urls.*.display_url' => ['required', 'string', 'max:200'],
            'tweets.*.entities.urls.*.start' => ['required', 'integer', 'min:0'],
            'tweets.*.entities.urls.*.end' => ['required', 'integer', 'gt:tweets.*.entities.urls.*.start'],

            'tweets.*.entities.mentions' => ['nullable', 'array'],
            'tweets.*.entities.mentions.*.username' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z0-9_]+$/'],
            'tweets.*.entities.mentions.*.user_id' => ['required', 'string', 'max:50'],
            'tweets.*.entities.mentions.*.start' => ['required', 'integer', 'min:0'],
            'tweets.*.entities.mentions.*.end' => ['required', 'integer', 'min:0'],

            'tweets.*.entities.hashtags' => ['nullable', 'array'],
            'tweets.*.entities.hashtags.*.tag' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9_]+$/'],
            'tweets.*.entities.hashtags.*.start' => ['required', 'integer', 'min:0'],
            'tweets.*.entities.hashtags.*.end' => ['required', 'integer', 'min:0'],

            'tweets.*.entities.cashtags' => ['nullable', 'array'],
            'tweets.*.entities.cashtags.*.tag' => ['required', 'string', 'max:10', 'alpha'],
            'tweets.*.entities.cashtags.*.start' => ['required', 'integer', 'min:0'],
            'tweets.*.entities.cashtags.*.end' => ['required', 'integer', 'min:0'],

            // Poll data
            'tweets.*.poll' => ['nullable', 'required_if:tweets.*.type,poll', 'array'],
            'tweets.*.poll.options' => ['required_with:tweets.*.poll', 'array', 'min:2', 'max:4'],
            'tweets.*.poll.options.*.label' => ['required', 'string', 'max:25'],
            'tweets.*.poll.options.*.votes' => ['required', 'integer', 'min:0'],
            'tweets.*.poll.total_votes' => ['required_with:tweets.*.poll', 'integer', 'min:0'],
            'tweets.*.poll.duration_minutes' => ['required_with:tweets.*.poll', 'integer', 'min:5', 'max:10080'],
            'tweets.*.poll.end_datetime' => ['required_with:tweets.*.poll', 'date'],
            'tweets.*.poll.voting_status' => ['required_with:tweets.*.poll', Rule::in(['open', 'closed'])],

            // Geo data
            'tweets.*.geo' => ['nullable', 'array'],
            'tweets.*.geo.latitude' => ['required_with:tweets.*.geo', 'numeric', 'between:-90,90'],
            'tweets.*.geo.longitude' => ['required_with:tweets.*.geo', 'numeric', 'between:-180,180'],
            'tweets.*.geo.place_id' => ['nullable', 'string', 'max:50'],
            'tweets.*.geo.place_name' => ['nullable', 'string', 'max:200'],
            'tweets.*.geo.country_code' => ['nullable', 'string', 'size:2', 'alpha'],

            // Media attachments
            'tweets.*.media' => ['nullable', 'array', 'max:4'],
            'tweets.*.media.*.type' => ['required', Rule::enum(MediaType::class)],
            'tweets.*.media.*.url' => ['required', 'url:http,https', 'max:2000'],
            'tweets.*.media.*.thumbnail_url' => ['nullable', 'url:http,https', 'max:2000'],
            'tweets.*.media.*.alt_text' => ['nullable', 'string', 'max:1000'],
            'tweets.*.media.*.width' => ['required', 'integer', 'min:1', 'max:10000'],
            'tweets.*.media.*.height' => ['required', 'integer', 'min:1', 'max:10000'],
            'tweets.*.media.*.duration_ms' => ['nullable', 'required_if:tweets.*.media.*.type,video', 'integer', 'min:0', 'max:14400000'],
            'tweets.*.media.*.file_size' => ['required', 'integer', 'min:1', 'max:536870912'],
            'tweets.*.media.*.content_type' => ['required', 'string', 'regex:/^(image|video|audio)\/.+$/'],
            'tweets.*.media.*.processing_info' => ['nullable', 'array'],
            'tweets.*.media.*.processing_info.state' => ['required_with:tweets.*.media.*.processing_info', Rule::in(['pending', 'in_progress', 'succeeded', 'failed'])],
            'tweets.*.media.*.processing_info.progress_percent' => ['nullable', 'integer', 'between:0,100'],
            'tweets.*.media.*.video_variants' => ['nullable', 'array'],
            'tweets.*.media.*.video_variants.*.bitrate' => ['required', 'integer', 'min:0'],
            'tweets.*.media.*.video_variants.*.content_type' => ['required', 'string'],
            'tweets.*.media.*.video_variants.*.url' => ['required', 'url:http,https'],

            // Engagement counts
            'tweets.*.engagement' => ['required', 'array'],
            'tweets.*.engagement.reply_count' => ['required', 'integer', 'min:0'],
            'tweets.*.engagement.retweet_count' => ['required', 'integer', 'min:0'],
            'tweets.*.engagement.like_count' => ['required', 'integer', 'min:0'],
            'tweets.*.engagement.quote_count' => ['required', 'integer', 'min:0'],
            'tweets.*.engagement.bookmark_count' => ['required', 'integer', 'min:0'],
            'tweets.*.engagement.impression_count' => ['required', 'integer', 'min:0'],

            // Per-tweet analytics (daily breakdown)
            'tweets.*.analytics' => ['nullable', 'array'],
            'tweets.*.analytics.*.date' => ['required', 'date'],
            'tweets.*.analytics.*.impressions' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.engagements' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.detail_expands' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.link_clicks' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.profile_clicks' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.media_views' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.media_engagements' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.hashtag_clicks' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.url_clicks' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.user_follows' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.engagement_rate' => ['required', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.audience_demographics' => ['nullable', 'array'],
            'tweets.*.analytics.*.audience_demographics.age_ranges' => ['nullable', 'array'],
            'tweets.*.analytics.*.audience_demographics.age_ranges.*.range' => ['required', 'string'],
            'tweets.*.analytics.*.audience_demographics.age_ranges.*.percentage' => ['required', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.audience_demographics.gender' => ['nullable', 'array'],
            'tweets.*.analytics.*.audience_demographics.gender.male' => ['required_with:tweets.*.analytics.*.audience_demographics.gender', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.audience_demographics.gender.female' => ['required_with:tweets.*.analytics.*.audience_demographics.gender', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.audience_demographics.gender.other' => ['nullable', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.reach_by_country' => ['nullable', 'array'],
            'tweets.*.analytics.*.reach_by_country.*.country_code' => ['required', 'string', 'size:2'],
            'tweets.*.analytics.*.reach_by_country.*.impressions' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.reach_by_country.*.percentage' => ['required', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.device_breakdown' => ['nullable', 'array'],
            'tweets.*.analytics.*.device_breakdown.desktop' => ['nullable', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.device_breakdown.mobile' => ['nullable', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.device_breakdown.tablet' => ['nullable', 'numeric', 'between:0,100'],
            'tweets.*.analytics.*.hourly_impressions' => ['nullable', 'array', 'size:24'],
            'tweets.*.analytics.*.hourly_impressions.*' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.referral_sources' => ['nullable', 'array'],
            'tweets.*.analytics.*.referral_sources.*.source' => ['required', 'string', 'max:100'],
            'tweets.*.analytics.*.referral_sources.*.count' => ['required', 'integer', 'min:0'],
            'tweets.*.analytics.*.referral_sources.*.percentage' => ['required', 'numeric', 'between:0,100'],

            // Reply/thread references
            'tweets.*.in_reply_to_external_id' => ['nullable', 'string', 'max:50'],
            'tweets.*.quoted_external_id' => ['nullable', 'string', 'max:50'],
            'tweets.*.retweeted_external_id' => ['nullable', 'string', 'max:50'],
        ];
    }
}
