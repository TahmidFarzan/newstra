<?php

namespace App\Helpers;

class SettingHelper
{
    public const NAME_THEME_SETTING = 'Theme Setting';
    public const NAME_GOOGLE_SEO_SETTING = 'Google SEO Setting';

    public const THEME_OPTION_KEY_HEADER_MENU = 'header-menu';
    public const THEME_OPTION_KEY_GOOGLE_AD = 'google-ad';
    public const THEME_OPTION_KEY_SITE_EXTRA_FEATURE = 'site-extra-feature';
    public const THEME_OPTION_KEY_TOPBAR_FOOTER_MENU = 'topbar-footer-menu';
    public const THEME_OPTION_KEY_SOCIAL_LINK = 'social-link';

    public const THEME_OPTION_VALUE_SHOW_LOGO_ON_HEADER_MENU = 'show-logo-on-header-menu';
    public const THEME_OPTION_VALUE_SHOW_NAME_ON_HEADER_MENU = 'show-name-on-header-menu';

    public const THEME_OPTION_VALUE_OPTION_SHOW_FOOTER_MENU = 'show-footer-menu';
    public const THEME_OPTION_VALUE_OPTION_SHOW_TOPBAR_MENU = 'show-topbar-menu';

    public const THEME_OPTION_VALUE_FB_SOCIAL_LINK          = 'fb-social-link';
    public const THEME_OPTION_VALUE_YOUTUBE_SOCIAL_LINK     = 'youtube-social-link';
    public const THEME_OPTION_VALUE_GOOGLE_NEWS_SOCIAL_LINK = 'google-news-social-link';
    public const THEME_OPTION_VALUE_INSTAGRAM_SOCIAL_LINK   = 'instagram-social-link';
    public const THEME_OPTION_VALUE_X_SOCIAL_LINK           = 'x-social-link';
    public const THEME_OPTION_VALUE_LINKEDIN_SOCIAL_LINK    = 'linkedin-social-link';
    public const THEME_OPTION_VALUE_TIKTOK_SOCIAL_LINK      = 'tiktok-social-link';
    public const THEME_OPTION_VALUE_WHATSAPP_SOCIAL_LINK    = 'whatsapp-social-link';
    public const THEME_OPTION_VALUE_TELEGRAM_SOCIAL_LINK    = 'telegram-social-link';
    public const THEME_OPTION_VALUE_PINTEREST_SOCIAL_LINK   = 'pinterest-social-link';
    public const THEME_OPTION_VALUE_THREADS_SOCIAL_LINK     = 'threads-social-link';
    public const THEME_OPTION_VALUE_REDDIT_SOCIAL_LINK      = 'reddit-social-link';
    public const THEME_OPTION_VALUE_SNAPCHAT_SOCIAL_LINK    = 'snapchat-social-link';
    public const THEME_OPTION_VALUE_DISCORD_SOCIAL_LINK     = 'discord-social-link';
    public const THEME_OPTION_VALUE_MESSENGER_SOCIAL_LINK   = 'messenger-social-link';
    public const THEME_OPTION_VALUE_GITHUB_SOCIAL_LINK      = 'github-social-link';

    public const THEME_OPTION_VALUE_GOOGLE_AD_ENABLE     = 'google-ad-enable';

    public const THEME_OPTION_VALUE_SHOW_BREAKING_NEWS = 'show-breaking-news';

    public const THEME_OPTION_VALUE_SHOW_TRENDS        = 'show-trends';
    public const THEME_OPTION_VALUE_SHOW_SURVEYS       = 'show-surveys';
    public const THEME_OPTION_VALUE_SHOW_QUIZZES       = 'show-quizzes';

    public const GOOGLE_SEO_OPTION_VALUE_GOOGLE_SEARCH_CONSOLE_HEADER     = 'google-search-console-header';
    public const GOOGLE_SEO_OPTION_VALUE_GOOGLE_ANALYTIC_HEADER       = 'google-analytic-header';
    public const GOOGLE_SEO_OPTION_VALUE_GOOGLE_TAG_MANAGER_HEADER    = 'google-tag-manager-header';
    public const GOOGLE_SEO_OPTION_VALUE_GOOGLE_TAG_MANAGER_BODY      = 'google-tag-manager-body';

    public static function themeOptions(): array
    {
        return [
            self::THEME_OPTION_KEY_HEADER_MENU => [
                self::THEME_OPTION_VALUE_SHOW_LOGO_ON_HEADER_MENU => true,
                self::THEME_OPTION_VALUE_SHOW_NAME_ON_HEADER_MENU => true,
            ],

            self::THEME_OPTION_KEY_GOOGLE_AD => [
                self::THEME_OPTION_VALUE_GOOGLE_AD_ENABLE => false,
            ],

            self::THEME_OPTION_KEY_TOPBAR_FOOTER_MENU => [
                self::THEME_OPTION_VALUE_OPTION_SHOW_TOPBAR_MENU => true,
                self::THEME_OPTION_VALUE_OPTION_SHOW_FOOTER_MENU => true,
            ],

            self::THEME_OPTION_KEY_SOCIAL_LINK => [
                self::THEME_OPTION_VALUE_FB_SOCIAL_LINK => 'https://facebook.com',
                self::THEME_OPTION_VALUE_YOUTUBE_SOCIAL_LINK => 'https://youtube.com',
                self::THEME_OPTION_VALUE_GOOGLE_NEWS_SOCIAL_LINK => 'https://news.google.com',
                self::THEME_OPTION_VALUE_INSTAGRAM_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_X_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_LINKEDIN_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_TIKTOK_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_WHATSAPP_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_TELEGRAM_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_PINTEREST_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_REDDIT_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_SNAPCHAT_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_DISCORD_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_MESSENGER_SOCIAL_LINK => null,
                self::THEME_OPTION_VALUE_GITHUB_SOCIAL_LINK => null,
            ],

            self::THEME_OPTION_KEY_SITE_EXTRA_FEATURE => [
                self::THEME_OPTION_VALUE_SHOW_QUIZZES => true,
                self::THEME_OPTION_VALUE_SHOW_SURVEYS => true,

                self::THEME_OPTION_VALUE_SHOW_TRENDS => true,

                self::THEME_OPTION_VALUE_SHOW_BREAKING_NEWS => true,
            ],
        ];
    }


    public static function googleSEOOptions(): array
    {
        return [
            self::GOOGLE_SEO_OPTION_VALUE_GOOGLE_SEARCH_CONSOLE_HEADER => null,
            self::GOOGLE_SEO_OPTION_VALUE_GOOGLE_ANALYTIC_HEADER => null,
            self::GOOGLE_SEO_OPTION_VALUE_GOOGLE_TAG_MANAGER_HEADER => null,
            self::GOOGLE_SEO_OPTION_VALUE_GOOGLE_TAG_MANAGER_BODY => null,
        ];
    }
}
