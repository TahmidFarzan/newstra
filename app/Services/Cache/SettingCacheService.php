<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Helpers\SettingHelper;
use App\Models\Setting;

class SettingCacheService
{
    private static int $ttl = 300;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SETTING]));
    }

    public static function getThemeSetting(string $scope, ?int $ttl = null): ?Setting
    {
        return self::getSettingByName($scope, SettingHelper::NAME_THEME_SETTING, $ttl);
    }

    public static function getGoogleSEOSetting(string $scope, ?int $ttl = null): ?Setting
    {
        return self::getSettingByName($scope, SettingHelper::NAME_GOOGLE_SEO_SETTING, $ttl);
    }

    public static function getGoogleAdSetting(string $scope, ?int $ttl = null): ?Setting
    {
        return self::getSettingByName($scope, SettingHelper::NAME_GOOGLE_AD_SETTING, $ttl);
    }

    public static function getNewsSetting(string $scope, ?int $ttl = null): ?Setting
    {
        return self::getSettingByName($scope, SettingHelper::NAME_NEWS_SETTING, $ttl);
    }

    private static function getSettingByName(string $scope, string $name, ?int $ttl = null): ?Setting
    {
        $key = CacheHelper::key($scope, CacheHelper::MODEL_SETTING, 'record', [
            'name' => $name,
        ]);

        $tags = CacheHelper::tags([CacheHelper::MODEL_SETTING]);
        $cached = CacheServerHelper::getCachedData($key, $tags);

        if (! $cached) {
            $cached = Setting::where('name', $name)->orderBy('id', 'desc')->first();

            if ($cached) {
                CacheServerHelper::cachedData($key, $cached, $ttl ?? self::$ttl, $tags);
            }
        }

        return $cached;
    }
}
