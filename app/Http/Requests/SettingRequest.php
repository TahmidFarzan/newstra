<?php

namespace App\Http\Requests;

use App\Helpers\SettingHelper;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $setting = null;

        if ($this->route('slug')) {
            $setting = Setting::where('slug', $this->route('slug'))->first();
        }

        if (! $setting) {
            $setting = Setting::where('name', SettingHelper::NAME_THEME_SETTING)->first();
        }

        $validationRequest = [];

        if ($setting && $setting->name === SettingHelper::NAME_THEME_SETTING) {
            $validationRequest = [
                'show_logo_on_header_menu' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                'show_name_on_header_menu' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],

                'show_topbar_menu' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                'show_footer_menu' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],

                'fb_social_link'          => ['nullable', 'url', 'max:255'],
                'youtube_social_link'     => ['nullable', 'url', 'max:255'],
                'google_news_social_link' => ['nullable', 'url', 'max:255'],
                'instagram_social_link'   => ['nullable', 'url', 'max:255'],
                'x_social_link'         => ['nullable', 'url', 'max:255'],
                'linkedin_social_link'  => ['nullable', 'url', 'max:255'],
                'tiktok_social_link'    => ['nullable', 'url', 'max:255'],
                'whatsapp_social_link'  => ['nullable', 'url', 'max:255'],
                'telegram_social_link'  => ['nullable', 'url', 'max:255'],
                'pinterest_social_link' => ['nullable', 'url', 'max:255'],
                'threads_social_link'   => ['nullable', 'url', 'max:255'],
                'reddit_social_link'    => ['nullable', 'url', 'max:255'],
                'snapchat_social_link'  => ['nullable', 'url', 'max:255'],
                'discord_social_link'   => ['nullable', 'url', 'max:255'],
                'messenger_social_link' => ['nullable', 'url', 'max:255'],
                'github_social_link'    => ['nullable', 'url', 'max:255'],

                'google_search_console_header' => ['nullable', 'string'],
                'google_analytic_header'       => ['nullable', 'string'],
                'google_tag_manager_header'    => ['nullable', 'string'],
                'google_tag_manager_body'      => ['nullable', 'string'],

                'google_ad_enable' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],

                'show_trends' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                'show_surveys' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                'show_quizzes' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                'show_breaking_news' => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
            ];
        }

        return $validationRequest;
    }

    public function messages(): array
    {
        $labels = [
            'show_logo_on_header_menu' => 'Show logo on header menu',
            'show_name_on_header_menu' => 'Show name on header menu',
            'show_topbar_menu'         => 'Show topbar menu',
            'show_footer_menu'         => 'Show footer menu',
            'show_trends'              => 'Show trends',
            'show_surveys'             => 'Show surveys',
            'show_quizzes'             => 'Show quizzes',
            'show_breaking_news'       => 'Show breaking news',
            'google_ad_enable'         => 'Google ad enable',

            'fb_social_link'          => 'Facebook link',
            'youtube_social_link'     => 'YouTube link',
            'google_news_social_link' => 'Google News link',
            'instagram_social_link'   => 'Instagram link',
            'x_social_link'         => 'X (Twitter) link',
            'linkedin_social_link'  => 'LinkedIn link',
            'tiktok_social_link'    => 'TikTok link',
            'whatsapp_social_link'  => 'WhatsApp link',
            'telegram_social_link'  => 'Telegram link',
            'pinterest_social_link' => 'Pinterest link',
            'threads_social_link'   => 'Threads link',
            'reddit_social_link'    => 'Reddit link',
            'snapchat_social_link'  => 'Snapchat link',
            'discord_social_link'   => 'Discord link',
            'messenger_social_link' => 'Messenger link',
            'github_social_link'    => 'GitHub link',

            'google_search_console_header' => 'Google Search Console header',
            'google_analytic_header'       => 'Google Analytics header',
            'google_tag_manager_header'    => 'Google Tag Manager header',
            'google_tag_manager_body'      => 'Google Tag Manager body',
        ];

        $messages = [];

        foreach ($labels as $field => $label) {
            $messages["{$field}.url"]  = "{$label} must be a valid URL.";
            $messages["{$field}.max"]  = "{$label} may not be greater than 255 characters.";
            $messages["{$field}.in"]   = "{$label} must be either true or false.";
        }

        return $messages;
    }
}
