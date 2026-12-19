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
        $setting = $this->resolveSetting();
        $validationRequest = [];

        if ($setting && $setting->name === SettingHelper::NAME_THEME_SETTING) {
            $validationRequest = [
                SettingHelper::THEME_OPTION_KEY_HEADER_MENU => ['nullable', 'array'],
                SettingHelper::THEME_OPTION_KEY_HEADER_MENU . '.' . SettingHelper::THEME_OPTION_VALUE_SHOW_LOGO_ON_HEADER_MENU => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                SettingHelper::THEME_OPTION_KEY_HEADER_MENU . '.' . SettingHelper::THEME_OPTION_VALUE_SHOW_NAME_ON_HEADER_MENU => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],

                SettingHelper::THEME_OPTION_KEY_TOPBAR_FOOTER_MENU => ['nullable', 'array'],
                SettingHelper::THEME_OPTION_KEY_TOPBAR_FOOTER_MENU . '.' . SettingHelper::THEME_OPTION_VALUE_OPTION_SHOW_TOPBAR_MENU => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                SettingHelper::THEME_OPTION_KEY_TOPBAR_FOOTER_MENU . '.' . SettingHelper::THEME_OPTION_VALUE_OPTION_SHOW_FOOTER_MENU => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],

                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK => ['nullable', 'array'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_FB_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_YOUTUBE_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_GOOGLE_NEWS_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_INSTAGRAM_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_X_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_LINKEDIN_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_TIKTOK_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_WHATSAPP_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_TELEGRAM_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_PINTEREST_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_THREADS_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_REDDIT_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_SNAPCHAT_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_DISCORD_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_MESSENGER_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
                SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_GITHUB_SOCIAL_LINK => ['nullable', 'url', 'max:255'],
            ];
        }

        if ($setting && $setting->name === SettingHelper::NAME_GOOGLE_SEO_SETTING) {
            $validationRequest = [
                SettingHelper::GOOGLE_SEO_OPTION_VALUE_GOOGLE_SEARCH_CONSOLE_HEADER => ['nullable', 'string'],
                SettingHelper::GOOGLE_SEO_OPTION_VALUE_GOOGLE_ANALYTIC_HEADER => ['nullable', 'string'],
                SettingHelper::GOOGLE_SEO_OPTION_VALUE_GOOGLE_TAG_MANAGER_HEADER => ['nullable', 'string'],
                SettingHelper::GOOGLE_SEO_OPTION_VALUE_GOOGLE_TAG_MANAGER_BODY => ['nullable', 'string'],
            ];
        }

        if ($setting && $setting->name === SettingHelper::NAME_GOOGLE_AD_SETTING) {
            $validationRequest = [
                SettingHelper::GOOGLE_AD_OPTION_VALUE_GOOGLE_AD_ENABLE => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
            ];
        }

        if ($setting && $setting->name === SettingHelper::NAME_NEWS_SETTING) {
            $validationRequest = [
                SettingHelper::NEWS_OPTION_VALUE_SHOW_BREAKING_NEWS => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                SettingHelper::NEWS_OPTION_VALUE_SHOW_TRENDS => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                SettingHelper::NEWS_OPTION_VALUE_SHOW_SURVEYS => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
                SettingHelper::NEWS_OPTION_VALUE_SHOW_QUIZZES => ['nullable', Rule::in([true, false, 1, 0, '1', '0'])],
            ];
        }

        return $validationRequest;
    }

    public function messages(): array
    {
        $labels = [
            SettingHelper::THEME_OPTION_KEY_HEADER_MENU . '.' . SettingHelper::THEME_OPTION_VALUE_SHOW_LOGO_ON_HEADER_MENU => 'Show logo on header menu',
            SettingHelper::THEME_OPTION_KEY_HEADER_MENU . '.' . SettingHelper::THEME_OPTION_VALUE_SHOW_NAME_ON_HEADER_MENU => 'Show name on header menu',
            SettingHelper::THEME_OPTION_KEY_TOPBAR_FOOTER_MENU . '.' . SettingHelper::THEME_OPTION_VALUE_OPTION_SHOW_TOPBAR_MENU => 'Show topbar menu',
            SettingHelper::THEME_OPTION_KEY_TOPBAR_FOOTER_MENU . '.' . SettingHelper::THEME_OPTION_VALUE_OPTION_SHOW_FOOTER_MENU => 'Show footer menu',

            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_FB_SOCIAL_LINK => 'Facebook link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_YOUTUBE_SOCIAL_LINK => 'YouTube link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_GOOGLE_NEWS_SOCIAL_LINK => 'Google News link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_INSTAGRAM_SOCIAL_LINK => 'Instagram link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_X_SOCIAL_LINK => 'X (Twitter) link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_LINKEDIN_SOCIAL_LINK => 'LinkedIn link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_TIKTOK_SOCIAL_LINK => 'TikTok link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_WHATSAPP_SOCIAL_LINK => 'WhatsApp link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_TELEGRAM_SOCIAL_LINK => 'Telegram link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_PINTEREST_SOCIAL_LINK => 'Pinterest link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_THREADS_SOCIAL_LINK => 'Threads link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_REDDIT_SOCIAL_LINK => 'Reddit link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_SNAPCHAT_SOCIAL_LINK => 'Snapchat link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_DISCORD_SOCIAL_LINK => 'Discord link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_MESSENGER_SOCIAL_LINK => 'Messenger link',
            SettingHelper::THEME_OPTION_KEY_SOCIAL_LINK . '.' . SettingHelper::THEME_OPTION_VALUE_GITHUB_SOCIAL_LINK => 'GitHub link',

            SettingHelper::NEWS_OPTION_VALUE_SHOW_BREAKING_NEWS => 'Show breaking news',
            SettingHelper::NEWS_OPTION_VALUE_SHOW_TRENDS => 'Show trends',
            SettingHelper::NEWS_OPTION_VALUE_SHOW_SURVEYS => 'Show surveys',
            SettingHelper::NEWS_OPTION_VALUE_SHOW_QUIZZES => 'Show quizzes',

            SettingHelper::GOOGLE_SEO_OPTION_VALUE_GOOGLE_SEARCH_CONSOLE_HEADER => 'Google Search Console header',
            SettingHelper::GOOGLE_SEO_OPTION_VALUE_GOOGLE_ANALYTIC_HEADER => 'Google Analytics header',
            SettingHelper::GOOGLE_SEO_OPTION_VALUE_GOOGLE_TAG_MANAGER_HEADER => 'Google Tag Manager header',
            SettingHelper::GOOGLE_SEO_OPTION_VALUE_GOOGLE_TAG_MANAGER_BODY => 'Google Tag Manager body',

            SettingHelper::GOOGLE_AD_OPTION_VALUE_GOOGLE_AD_ENABLE => 'Google ad enable',
        ];

        $messages = [];

        foreach ($labels as $field => $label) {
            $messages["{$field}.url"] = "{$label} must be a valid URL.";
            $messages["{$field}.max"] = "{$label} may not be greater than :max characters.";
            $messages["{$field}.in"] = "{$label} must be either true or false.";
        }

        return $messages;
    }

    private function resolveSetting(): ?Setting
    {
        $routeName = (string) $this->route()?->getName();

        return match (true) {
            str_contains($routeName, 'settings.theme.') => Setting::where('name', SettingHelper::NAME_THEME_SETTING)->first(),
            str_contains($routeName, 'settings.google-seo.') => Setting::where('name', SettingHelper::NAME_GOOGLE_SEO_SETTING)->first(),
            str_contains($routeName, 'settings.google-ad.') => Setting::where('name', SettingHelper::NAME_GOOGLE_AD_SETTING)->first(),
            str_contains($routeName, 'settings.news.') => Setting::where('name', SettingHelper::NAME_NEWS_SETTING)->first(),
            (bool) $this->route('slug') => Setting::where('slug', $this->route('slug'))->first(),
            default => Setting::where('name', SettingHelper::NAME_THEME_SETTING)->first(),
        };
    }
}
