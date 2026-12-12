<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\SettingHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingCacheService
{
    private static int $cachedTTL = 300;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SETTING]));
    }

    private static function dbSettings(): Collection
    {
        return Setting::orderBy('id', 'asc')->get();
    }

    private static function dbSettingByName(string $name): Setting
    {
        return Setting::where('name', $name)->firstOrFail();
    }

    private static function dbOptionGroup(string $settingName, string $groupName): array
    {
        $setting = static::dbSettingByName($settingName);

        $group = $setting->options[$groupName] ?? null;

        return is_array($group) ? $group : [];
    }

    public static function getSettings(string $key, ?int $cachedTTL = null): Collection
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'all');

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SETTING])
        );

        if (! $records) {
            $records = static::dbSettings();

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_SETTING])
            );
        }

        return $records;
    }

    public static function getSettingByName(string $key, string $name, ?int $cachedTTL = null): Setting
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'by-name', [
            'name' => $name,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SETTING])
        );

        if (! $record) {
            $record = static::dbSettingByName($name);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_SETTING])
            );
        }

        return $record;
    }

    public static function getSettingForThemeGoogleAd(string $key, ?int $cachedTTL = null)
    {
        $fullOptionKey = 'setting-by:' . SettingHelper::NAME_THEME_SETTING . ':option-key-by:' . SettingHelper::THEME_OPTION_GROUP_GOOGLE_AD;

        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'by-option-key', [
            'option_key' => $fullOptionKey,
        ]);

        $data = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SETTING])
        );

        if (! $data) {
            $data = static::dbOptionGroup(
                SettingHelper::NAME_THEME_SETTING,
                SettingHelper::THEME_OPTION_GROUP_GOOGLE_AD
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $data,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_SETTING])
            );
        }

        return $data;
    }

}
