<?php

namespace App\Helpers;

class SettingHelper
{
    public const NAME_THEME_SETTING = 'Theme Setting';

    public const OPTION_VALUE_TYPE_TEXT    = 'text';
    public const OPTION_VALUE_TYPE_STRING  = 'string';
    public const OPTION_VALUE_TYPE_BOOLEAN = 'boolean';
    public const OPTION_VALUE_TYPE_INTEGER = 'integer';
    public const OPTION_VALUE_TYPE_FLOAT   = 'float';
    public const OPTION_VALUE_TYPE_DECIMAL = 'decimal';
    public const OPTION_VALUE_TYPE_JSON    = 'json';
    public const OPTION_VALUE_TYPE_ARRAY   = 'array';
    public const OPTION_VALUE_TYPE_URL     = 'url';
    public const OPTION_VALUE_TYPE_COLOR   = 'color';


    public const THEME_OPTION_KEY_HEADER_MENU = 'header-menu';
    public const THEME_OPTION_KEY_GOOGLE_AD = 'google-ad';
    public const THEME_OPTION_KEY_SITE_EXTRA_FEATURE = 'site-extra-feature';
    public const THEME_OPTION_KEY_TOPBAR_FOOTER_MENU = 'topbar-footer-menu';
    public const THEME_OPTION_KEY_SOCIAL_LINK = 'social-link';
    public const THEME_OPTION_KEY_GOOGLE_SEO_SERVICE = 'google-seo-service';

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

    public const THEME_OPTION_VALUE_GOOGLE_SEARCH_CONSOLE_HEADER = 'google-search-console-header';
    public const THEME_OPTION_VALUE_GOOGLE_ANALYTIC_HEADER       = 'google-analytic-header';
    public const THEME_OPTION_VALUE_GOOGLE_TAG_MANAGER_HEADER    = 'google-tag-manager-header';
    public const THEME_OPTION_VALUE_GOOGLE_TAG_MANAGER_BODY      = 'google-tag-manager-body';

    public const THEME_OPTION_VALUE_GOOGLE_AD_ENABLE     = 'google-ad-enable';

    public const THEME_OPTION_VALUE_SHOW_BREAKING_NEWS = 'show-breaking-news';

    public const THEME_OPTION_VALUE_SHOW_TRENDS        = 'show-trends';
    public const THEME_OPTION_VALUE_SHOW_SURVEYS       = 'show-surveys';
    public const THEME_OPTION_VALUE_SHOW_QUIZZES       = 'show-quizzes';

    public static function optionValueTypes(): array
    {
        return [
            self::OPTION_VALUE_TYPE_TEXT,
            self::OPTION_VALUE_TYPE_STRING,
            self::OPTION_VALUE_TYPE_BOOLEAN,
            self::OPTION_VALUE_TYPE_INTEGER,
            self::OPTION_VALUE_TYPE_FLOAT,
            self::OPTION_VALUE_TYPE_DECIMAL,
            self::OPTION_VALUE_TYPE_JSON,
            self::OPTION_VALUE_TYPE_ARRAY,
            self::OPTION_VALUE_TYPE_URL,
            self::OPTION_VALUE_TYPE_COLOR
        ];
    }

    public static function themeOptions(): array
    {
        return [
            [
                'name' => self::THEME_OPTION_KEY_HEADER_MENU,
                'options' => [
                    self::THEME_OPTION_VALUE_SHOW_LOGO_ON_HEADER_MENU => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => true,
                    ],
                    self::THEME_OPTION_VALUE_SHOW_NAME_ON_HEADER_MENU => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => true,
                    ],
                ],
            ],

            [
                'name' => self::THEME_OPTION_KEY_GOOGLE_AD,
                'options' => [
                    self::THEME_OPTION_VALUE_GOOGLE_AD_ENABLE => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => false,
                    ],
                ],
            ],

            [
                'name' => self::THEME_OPTION_KEY_TOPBAR_FOOTER_MENU,
                'options' => [
                    self::THEME_OPTION_VALUE_OPTION_SHOW_TOPBAR_MENU => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => true,
                    ],
                    self::THEME_OPTION_VALUE_OPTION_SHOW_FOOTER_MENU => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => true,
                    ],
                ],
            ],

            [
                'name' => self::THEME_OPTION_KEY_SOCIAL_LINK,
                'options' => [
                    self::THEME_OPTION_VALUE_FB_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => 'https://facebook.com',
                    ],
                    self::THEME_OPTION_VALUE_YOUTUBE_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => 'https://youtube.com',
                    ],
                    self::THEME_OPTION_VALUE_GOOGLE_NEWS_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => 'https://news.google.com',
                    ],
                    self::THEME_OPTION_VALUE_INSTAGRAM_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_X_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_LINKEDIN_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_TIKTOK_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_WHATSAPP_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_TELEGRAM_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_PINTEREST_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_REDDIT_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_SNAPCHAT_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_DISCORD_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_MESSENGER_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_GITHUB_SOCIAL_LINK => [
                        'valueType' => self::OPTION_VALUE_TYPE_URL,
                        'value' => null,
                    ],
                ],
            ],

            [
                'name' => self::THEME_OPTION_KEY_GOOGLE_SEO_SERVICE,
                'options' => [
                    self::THEME_OPTION_VALUE_GOOGLE_SEARCH_CONSOLE_HEADER => [
                        'valueType' => self::OPTION_VALUE_TYPE_TEXT,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_GOOGLE_ANALYTIC_HEADER => [
                        'valueType' => self::OPTION_VALUE_TYPE_TEXT,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_GOOGLE_TAG_MANAGER_HEADER => [
                        'valueType' => self::OPTION_VALUE_TYPE_TEXT,
                        'value' => null,
                    ],
                    self::THEME_OPTION_VALUE_GOOGLE_TAG_MANAGER_BODY => [
                        'valueType' => self::OPTION_VALUE_TYPE_TEXT,
                        'value' => null,
                    ],
                ],
            ],

             [
                'name' => self::THEME_OPTION_KEY_SITE_EXTRA_FEATURE,
                'options' => [
                    self::THEME_OPTION_VALUE_SHOW_QUIZZES => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => true,
                    ],
                    self::THEME_OPTION_VALUE_SHOW_SURVEYS => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => true,
                    ],

                    self::THEME_OPTION_VALUE_SHOW_TRENDS => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => true,
                    ],

                    self::THEME_OPTION_VALUE_SHOW_BREAKING_NEWS => [
                        'valueType' => self::OPTION_VALUE_TYPE_BOOLEAN,
                        'value' => true,
                    ],
                ],
            ],
        ];
    }
}
