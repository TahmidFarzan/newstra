<?php

namespace App\Helpers;

class SettingHelper
{
    public const NAME_THEME_SETTING = 'Theme Setting';
    public const NAME_GOOGLE_SEO_SETTING = 'Google SEO Setting';

    public const THEME_OPTION_GROUP_HEADER_MENU = 'header-menu';
    public const THEME_OPTION_GROUP_GOOGLE_AD = 'google-ad';
    public const THEME_OPTION_GROUP_SITE_EXTRA_FEATURE = 'site-extra-feature';
    public const THEME_OPTION_GROUP_TOPBAR_FOOTER_MENU = 'topbar-footer-menu';
    public const THEME_OPTION_GROUP_SOCIAL_LINK = 'social-link';

    public const THEME_OPTION_INPUT_SHOW_LOGO_ON_HEADER_MENU = 'show_logo_on_header_menu';
    public const THEME_OPTION_INPUT_SHOW_NAME_ON_HEADER_MENU = 'show_name_on_header_menu';

    public const THEME_OPTION_INPUT_OPTION_SHOW_FOOTER_MENU = 'show_footer_menu';
    public const THEME_OPTION_INPUT_OPTION_SHOW_TOPBAR_MENU = 'show_topbar_menu';

    public const THEME_OPTION_INPUT_FB_SOCIAL_LINK          = 'fb_social_link';
    public const THEME_OPTION_INPUT_YOUTUBE_SOCIAL_LINK     = 'youtube_social_link';
    public const THEME_OPTION_INPUT_GOOGLE_NEWS_SOCIAL_LINK = 'google_news_social_link';
    public const THEME_OPTION_INPUT_INSTAGRAM_SOCIAL_LINK   = 'instagram_social_link';
    public const THEME_OPTION_INPUT_X_SOCIAL_LINK           = 'x_social_link';
    public const THEME_OPTION_INPUT_LINKEDIN_SOCIAL_LINK    = 'linkedin_social_link';
    public const THEME_OPTION_INPUT_TIKTOK_SOCIAL_LINK      = 'tiktok_social_link';
    public const THEME_OPTION_INPUT_WHATSAPP_SOCIAL_LINK    = 'whatsapp_social_link';
    public const THEME_OPTION_INPUT_TELEGRAM_SOCIAL_LINK    = 'telegram_social_link';
    public const THEME_OPTION_INPUT_PINTEREST_SOCIAL_LINK   = 'pinterest_social_link';
    public const THEME_OPTION_INPUT_THREADS_SOCIAL_LINK     = 'threads_social_link';
    public const THEME_OPTION_INPUT_REDDIT_SOCIAL_LINK      = 'reddit_social_link';
    public const THEME_OPTION_INPUT_SNAPCHAT_SOCIAL_LINK    = 'snapchat_social_link';
    public const THEME_OPTION_INPUT_DISCORD_SOCIAL_LINK     = 'discord_social_link';
    public const THEME_OPTION_INPUT_MESSENGER_SOCIAL_LINK   = 'messenger_social_link';
    public const THEME_OPTION_INPUT_GITHUB_SOCIAL_LINK      = 'github_social_link';

    public const THEME_OPTION_INPUT_GOOGLE_AD_ENABLE     = 'google_ad_enable';

    public const THEME_OPTION_INPUT_SHOW_BREAKING_NEWS = 'show_breaking_news';

    public const THEME_OPTION_INPUT_SHOW_TRENDS        = 'show_trends';
    public const THEME_OPTION_INPUT_SHOW_SURVEYS       = 'show_surveys';
    public const THEME_OPTION_INPUT_SHOW_QUIZZES       = 'show_quizzes';

    public const GOOGLE_SEO_OPTION_INPUT_GOOGLE_SEARCH_CONSOLE_HEADER = 'google_search_console_header';
    public const GOOGLE_SEO_OPTION_INPUT_GOOGLE_ANALYTIC_HEADER       = 'google_analytic_header';
    public const GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_HEADER    = 'google_tag_manager_header';
    public const GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_BODY      = 'google_tag_manager_body';

    public static function themeOptions(): array
    {
        return [
            self::THEME_OPTION_GROUP_HEADER_MENU => [
                self::THEME_OPTION_INPUT_SHOW_LOGO_ON_HEADER_MENU => true,
                self::THEME_OPTION_INPUT_SHOW_NAME_ON_HEADER_MENU => true,
            ],

            self::THEME_OPTION_GROUP_GOOGLE_AD => [
                self::THEME_OPTION_INPUT_GOOGLE_AD_ENABLE => false,
            ],

            self::THEME_OPTION_GROUP_TOPBAR_FOOTER_MENU => [
                self::THEME_OPTION_INPUT_OPTION_SHOW_TOPBAR_MENU => true,
                self::THEME_OPTION_INPUT_OPTION_SHOW_FOOTER_MENU => true,
            ],

            self::THEME_OPTION_GROUP_SOCIAL_LINK => [
                self::THEME_OPTION_INPUT_FB_SOCIAL_LINK => 'https://facebook.com',
                self::THEME_OPTION_INPUT_YOUTUBE_SOCIAL_LINK => 'https://youtube.com',
                self::THEME_OPTION_INPUT_GOOGLE_NEWS_SOCIAL_LINK => 'https://news.google.com',
                self::THEME_OPTION_INPUT_INSTAGRAM_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_X_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_LINKEDIN_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_TIKTOK_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_WHATSAPP_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_TELEGRAM_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_PINTEREST_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_REDDIT_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_SNAPCHAT_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_DISCORD_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_MESSENGER_SOCIAL_LINK => null,
                self::THEME_OPTION_INPUT_GITHUB_SOCIAL_LINK => null,
            ],

            self::THEME_OPTION_GROUP_SITE_EXTRA_FEATURE => [
                self::THEME_OPTION_INPUT_SHOW_QUIZZES => true,
                self::THEME_OPTION_INPUT_SHOW_SURVEYS => true,

                self::THEME_OPTION_INPUT_SHOW_TRENDS => true,

                self::THEME_OPTION_INPUT_SHOW_BREAKING_NEWS => true,
            ],
        ];
    }


    public static function googleSEOOptions(): array
    {
        return [
            self::GOOGLE_SEO_OPTION_INPUT_GOOGLE_SEARCH_CONSOLE_HEADER => null,
            self::GOOGLE_SEO_OPTION_INPUT_GOOGLE_ANALYTIC_HEADER => null,
            self::GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_HEADER => null,
            self::GOOGLE_SEO_OPTION_INPUT_GOOGLE_TAG_MANAGER_BODY => null,
        ];
    }
}
