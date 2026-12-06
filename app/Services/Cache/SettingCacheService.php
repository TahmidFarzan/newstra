<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\SettingHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingCacheService
{
    private int $cachedTTL = 300;
    private string $mainTag = CacheHelper::TAG_SETTING;
    private string $secondKey = CacheHelper::KEY_SETTING;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag([$this->mainTag, CacheHelper::TAG_PAGE]);
    }

    private function dbSettings(): Collection
    {
        return Setting::orderBy('id', 'asc')->get();
    }

    private function dbSettingByName(string $name): Setting
    {
        return Setting::where('name', $name)->orderBy('id', 'desc')->firstOrFail();
    }

    private function dbOptionGroup(string $settingName, string $groupName): array
    {
        $setting = $this->dbSettingByName($settingName);

        foreach ($setting->options ?? [] as $group) {
            if (($group['name'] ?? null) === $groupName) {
                return $group['options'] ?? [];
            }
        }

        return [];
    }

    public function getSettings(string $key, ?int $cachedTTL = null): Collection
    {
        $cacheKey = CacheHelper::cacheKeyGenerateSettings($key, $this->secondKey);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $key,
                $this->mainTag,
            ]
        );

        if (! $records) {
            $records = $this->dbSettings();

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                [
                    $key,
                    $this->mainTag,
                ]
            );
        }

        return $records;
    }

    public function getSettingByName(string $key, string $name, ?int $cachedTTL = null): Setting
    {
        $cacheKey = CacheHelper::cacheKeyGenerateSingleRecordByName($key, $this->secondKey, $name);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $key,
                $this->mainTag,
            ]
        );

        if (! $record) {
            $record = $this->dbSettingByName($name);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                [
                    $key,
                    $this->mainTag,
                ]
            );
        }

        return $record;
    }

    public function getSettingForThemeGoogleService(string $key, ?int $cachedTTL = null)
    {
        $fullOptionKey = 'setting-by:' . SettingHelper::NAME_THEME_SETTING . ':option-key-by:' . SettingHelper::THEME_OPTION_KEY_GOOGLE_SEO_SERVICE;

        $cacheKey = CacheHelper::cacheKeyGenerateData($key, $this->secondKey, $fullOptionKey);

        $data = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $key,
                $this->mainTag,
            ]
        );

        if (! $data) {
            $data = $this->dbOptionGroup(
                SettingHelper::NAME_THEME_SETTING,
                SettingHelper::THEME_OPTION_KEY_GOOGLE_SEO_SERVICE
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $data,
                $cachedTTL ?? $this->cachedTTL,
                [
                    $key,
                    $this->mainTag,
                ]
            );
        }

        return $data;
    }

    public function getSettingForThemeGoogleAd(string $key, ?int $cachedTTL = null)
    {
        $fullOptionKey = 'setting-by:' . SettingHelper::NAME_THEME_SETTING . ':option-key-by:' . SettingHelper::THEME_OPTION_KEY_GOOGLE_AD;

        $cacheKey = CacheHelper::cacheKeyGenerateData($key, $this->secondKey, $fullOptionKey);

        $data = CacheServerHelper::getCachedData(
            $cacheKey,
            [
                $key,
                $this->mainTag,
            ]
        );

        if (! $data) {
            $data = $this->dbOptionGroup(
                SettingHelper::NAME_THEME_SETTING,
                SettingHelper::THEME_OPTION_KEY_GOOGLE_AD
            );

            CacheServerHelper::cachedData(
                $cacheKey,
                $data,
                $cachedTTL ?? $this->cachedTTL,
                [
                    $key,
                    $this->mainTag,
                ]
            );
        }

        return $data;
    }

}
