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

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SETTING]));
    }

    private function dbSettings(): Collection
    {
        return Setting::orderBy('id', 'asc')->get();
    }

    private function dbSettingByName(string $name): Setting
    {
        $setting = Setting::where('name', $name)->orderBy('id', 'desc')->first();

        if ($setting) {
            return $setting;
        }

        if ($name === SettingHelper::NAME_GOOGLE_SEO_SETTING) {
            return Setting::create([
                'name' => $name,
                'options' => array_map(
                    fn ($value) => ['value' => $value],
                    SettingHelper::googleSEOOptions()
                ),
            ]);
        }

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
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'all');

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SETTING])
        );

        if (! $records) {
            $records = $this->dbSettings();

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_SETTING])
            );
        }

        return $records;
    }

    public function getSettingByName(string $key, string $name, ?int $cachedTTL = null): Setting
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'by-name', [
            'name' => $name,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SETTING])
        );

        if (! $record) {
            $record = $this->dbSettingByName($name);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_SETTING])
            );
        }

        return $record;
    }

    public function getSettingForThemeGoogleAd(string $key, ?int $cachedTTL = null)
    {
        $fullOptionKey = 'setting-by:' . SettingHelper::NAME_THEME_SETTING . ':option-key-by:' . SettingHelper::THEME_OPTION_KEY_GOOGLE_AD;

        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SETTING, 'by-option-key', [
            'option_key' => $fullOptionKey,
        ]);

        $data = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SETTING])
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
                CacheHelper::tags([CacheHelper::MODEL_SETTING])
            );
        }

        return $data;
    }

}
