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
        $legacyGoogleAdKey = 'google-ad';

        $themeSetting = DB::table('settings')
            ->where('name', SettingHelper::NAME_THEME_SETTING)
            ->first();

        $themeOptions = $themeSetting ? $this->decodeOptions($themeSetting->options) : [];
        $legacyGoogleAd = $themeOptions[$legacyGoogleAdKey] ?? [];

        $googleAdEnable = $legacyGoogleAd[SettingHelper::GOOGLE_AD_OPTION_VALUE_GOOGLE_AD_ENABLE]
            ?? $themeOptions[SettingHelper::GOOGLE_AD_OPTION_VALUE_GOOGLE_AD_ENABLE]
            ?? false;

        $googleAdSetting = DB::table('settings')
            ->where('name', SettingHelper::NAME_GOOGLE_AD_SETTING)
            ->first();

        if (! $googleAdSetting) {
            DB::table('settings')->insert([
                'name' => SettingHelper::NAME_GOOGLE_AD_SETTING,
                'slug' => $this->availableSlug(),
                'options' => json_encode([
                    SettingHelper::GOOGLE_AD_OPTION_VALUE_GOOGLE_AD_ENABLE => $googleAdEnable,
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if ($themeSetting && array_key_exists($legacyGoogleAdKey, $themeOptions)) {
            unset($themeOptions[$legacyGoogleAdKey]);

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
        $legacyGoogleAdKey = 'google-ad';

        $googleAdSetting = DB::table('settings')
            ->where('name', SettingHelper::NAME_GOOGLE_AD_SETTING)
            ->first();

        if (! $googleAdSetting) {
            return;
        }

        $googleAdOptions = $this->decodeOptions($googleAdSetting->options);

        $themeSetting = DB::table('settings')
            ->where('name', SettingHelper::NAME_THEME_SETTING)
            ->first();

        if ($themeSetting) {
            $themeOptions = $this->decodeOptions($themeSetting->options);
            $themeOptions[$legacyGoogleAdKey] = [
                SettingHelper::GOOGLE_AD_OPTION_VALUE_GOOGLE_AD_ENABLE => $googleAdOptions[SettingHelper::GOOGLE_AD_OPTION_VALUE_GOOGLE_AD_ENABLE] ?? false,
            ];

            DB::table('settings')
                ->where('id', $themeSetting->id)
                ->update([
                    'options' => json_encode($themeOptions),
                    'updated_at' => now(),
                ]);
        }

        DB::table('settings')->where('id', $googleAdSetting->id)->delete();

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
        $base = Str::slug(SettingHelper::NAME_GOOGLE_AD_SETTING);
        $slug = $base;
        $suffix = 1;

        while (DB::table('settings')->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
};
