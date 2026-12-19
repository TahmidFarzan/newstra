<?php

use App\Helpers\SettingHelper;
use App\Services\Cache\SettingCacheService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $legacyGroupKey = SettingHelper::THEME_OPTION_KEY_SITE_EXTRA_FEATURE;

        $themeSetting = DB::table('settings')
            ->where('name', SettingHelper::NAME_THEME_SETTING)
            ->first();

        $themeOptions = $themeSetting ? $this->decodeOptions($themeSetting->options) : [];
        $legacyGroup = is_array($themeOptions[$legacyGroupKey] ?? null)
            ? $themeOptions[$legacyGroupKey]
            : [];

        $newsOptions = [];

        foreach (SettingHelper::newsOptions() as $optionName => $defaultValue) {
            $newsOptions[$optionName] = array_key_exists($optionName, $legacyGroup)
                ? $legacyGroup[$optionName]
                : $defaultValue;
        }

        $newsSetting = DB::table('settings')
            ->where('name', SettingHelper::NAME_NEWS_SETTING)
            ->first();

        if (! $newsSetting) {
            DB::table('settings')->insert([
                'name' => SettingHelper::NAME_NEWS_SETTING,
                'slug' => $this->availableSlug(),
                'options' => json_encode($newsOptions),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $currentOptions = $this->decodeOptions($newsSetting->options);
            $mergedOptions = array_replace($newsOptions, $currentOptions);

            if ($mergedOptions != $currentOptions) {
                DB::table('settings')
                    ->where('id', $newsSetting->id)
                    ->update([
                        'options' => json_encode($mergedOptions),
                        'updated_at' => now(),
                    ]);
            }
        }

        if ($themeSetting && array_key_exists($legacyGroupKey, $themeOptions)) {
            unset($themeOptions[$legacyGroupKey]);

            DB::table('settings')
                ->where('id', $themeSetting->id)
                ->update([
                    'options' => json_encode($themeOptions),
                    'updated_at' => now(),
                ]);
        }

        SettingCacheService::clearCached();
    }

    public function down(): void
    {
        $legacyGroupKey = SettingHelper::THEME_OPTION_KEY_SITE_EXTRA_FEATURE;

        $newsSetting = DB::table('settings')
            ->where('name', SettingHelper::NAME_NEWS_SETTING)
            ->first();

        if (! $newsSetting) {
            return;
        }

        $newsOptions = $this->decodeOptions($newsSetting->options);

        $themeSetting = DB::table('settings')
            ->where('name', SettingHelper::NAME_THEME_SETTING)
            ->first();

        if ($themeSetting) {
            $themeOptions = $this->decodeOptions($themeSetting->options);
            $legacyGroup = [];

            foreach (SettingHelper::newsOptions() as $optionName => $defaultValue) {
                $legacyGroup[$optionName] = array_key_exists($optionName, $newsOptions)
                    ? $newsOptions[$optionName]
                    : $defaultValue;
            }

            $themeOptions[$legacyGroupKey] = $legacyGroup;

            DB::table('settings')
                ->where('id', $themeSetting->id)
                ->update([
                    'options' => json_encode($themeOptions),
                    'updated_at' => now(),
                ]);
        }

        DB::table('settings')->where('id', $newsSetting->id)->delete();

        SettingCacheService::clearCached();
    }

    private function decodeOptions(mixed $options): array
    {
        if (is_array($options)) {
            return $options;
        }

        if (is_string($options)) {
            $decoded = json_decode($options, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    private function availableSlug(): string
    {
        $base = Str::slug(SettingHelper::NAME_NEWS_SETTING);
        $slug = $base;
        $suffix = 1;

        while (DB::table('settings')->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
};
