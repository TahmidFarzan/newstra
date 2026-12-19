<?php

namespace App\Services\BackOffice;

use App\Helpers\ArtisanCommandHelper;
use App\Helpers\SettingHelper;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SettingService
{
    public function new(): Setting
    {
        return new Setting();
    }

    public function find(string $slug): Setting
    {
        return Setting::with([
            'activityLogs' => fn ($query) => $query->latest()->limit(10),
            'activityLogs.causer',
            'latestActivityLog',
            'latestActivityLog.causer',
        ])->where('slug', $slug)->firstOrFail();
    }

    public function findByName(string $name): Setting
    {
        return Setting::with([
            'activityLogs' => fn ($query) => $query->latest()->limit(10),
            'activityLogs.causer',
            'latestActivityLog',
            'latestActivityLog.causer',
        ])->where('name', $name)->firstOrFail();
    }

    public function findTheme(): Setting
    {
        return $this->findByName(SettingHelper::NAME_THEME_SETTING);
    }

    public function findGoogleSEO(): Setting
    {
        return $this->findByName(SettingHelper::NAME_GOOGLE_SEO_SETTING);
    }

    public function findGoogleAD(): Setting
    {
        return $this->findByName(SettingHelper::NAME_GOOGLE_AD_SETTING);
    }

    public function findNews(): Setting
    {
        $setting = Setting::with([
            'activityLogs' => fn ($query) => $query->latest()->limit(10),
            'activityLogs.causer',
            'latestActivityLog',
            'latestActivityLog.causer',
        ])->where('name', SettingHelper::NAME_NEWS_SETTING)->first();

        if ($setting) {
            return $setting;
        }

        $defaults = SettingHelper::newsOptions();
        $theme = Setting::where('name', SettingHelper::NAME_THEME_SETTING)->first();
        $themeOptions = is_array($theme?->options) ? $theme->options : [];
        $legacyGroup = is_array($themeOptions[SettingHelper::THEME_OPTION_KEY_SITE_EXTRA_FEATURE] ?? null)
            ? $themeOptions[SettingHelper::THEME_OPTION_KEY_SITE_EXTRA_FEATURE]
            : [];

        foreach ($defaults as $key => $defaultValue) {
            if (array_key_exists($key, $legacyGroup)) {
                $defaults[$key] = $legacyGroup[$key];
            }
        }

        return Setting::create([
            'name' => SettingHelper::NAME_NEWS_SETTING,
            'options' => $defaults,
        ]);
    }

    public function queueStart(): array
    {
        try {
            ArtisanCommandHelper::queueWorkStartCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.flush_monitor.start.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to start queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.flush_monitor.start.failed'),
            ];
        }
    }

    public function queueRestart(): array
    {
        try {
            ArtisanCommandHelper::queueWorkReStartCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.flush_monitor.restart.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to restart queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.flush_monitor.restart.failed'),
            ];
        }
    }

    public function queueClear(): array
    {
        try {
            ArtisanCommandHelper::queueClearCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.flush_monitor.clear.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to clear queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.flush_monitor.clear.failed'),
            ];
        }
    }

    public function queueFlush(): array
    {
        try {
            ArtisanCommandHelper::queueFlushCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.flush_monitor.purge.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to flush queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.flush_monitor.purge.failed'),
            ];
        }
    }

    public function queueMonitorPurge(): array
    {
        try {
            ArtisanCommandHelper::queueMonitorPurgeCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.queue_monitor.purge.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to purge queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.queue_monitor.purge.failed'),
            ];
        }
    }

    public function queueMonitorStale(): array
    {
        try {
            ArtisanCommandHelper::queueMonitorStaleCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.queue_monitor.stale.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to stale queue monitor.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.queue_monitor.stale.failed'),
            ];
        }
    }

    public function scheduleStart(): array
    {
        try {
            ArtisanCommandHelper::scheduleWorkCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.schedule.start.success'),
            ];
        } catch (Exception $ex) {
            Log::error('Failed to start schedule.', [
                'exception' => $ex->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.schedule.start.failed'),
            ];
        }
    }

    public function scheduleStop(): array
    {
        try {
            ArtisanCommandHelper::scheduleInterruptCMD();

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.schedule.stop.success'),
            ];
        } catch (Exception $ex) {
            Log::error('Failed to stop schedule.', [
                'exception' => $ex->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.schedule.stop.failed'),
            ];
        }
    }

    public function saveAdsTxt(Request $request): array
    {
        try {
            $filePath = 'public/ads.txt';
            $directory = dirname(storage_path('app/' . $filePath));

            if (! File::isDirectory($directory)) {
                if (! File::makeDirectory($directory, 0755, true)) {
                    return [
                        'status' => 'error',
                        'message' => __('status-messages.setting.ads_txt.failed_directory_not_writable'),
                    ];
                }
            }

            if (! File::isWritable($directory)) {
                return [
                    'status' => 'error',
                    'message' => __('status-messages.setting.ads_txt.failed_directory'),
                ];
            }

            if ($request->filled('ads_txt')) {
                Storage::put($filePath, $request->input('ads_txt'));
            }

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.ads_txt.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save ads.txt.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.ads_txt.failed'),
            ];
        }
    }

    public function saveRobotsTxt(Request $request): array
    {
        try {
            $filePath = 'public/robots.txt';
            $directory = dirname(storage_path('app/' . $filePath));

            if (! File::isDirectory($directory)) {
                if (! File::makeDirectory($directory, 0755, true)) {
                    return [
                        'status' => 'error',
                        'message' => __('status-messages.setting.robots_txt.failed_directory_not_writable'),
                    ];
                }
            }

            if (! File::isWritable($directory)) {
                return [
                    'status' => 'error',
                    'message' => __('status-messages.setting.robots_txt.failed_directory'),
                ];
            }

            if ($request->filled('robots_txt')) {
                Storage::put($filePath, $request->input('robots_txt'));
            }

            return [
                'status' => 'success',
                'message' => __('status-messages.setting.robots_txt.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save robots.txt.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.setting.robots_txt.failed'),
            ];
        }
    }

    public function getAdsTxt(): string
    {
        return Storage::exists('public/ads.txt')
            ? Storage::get('public/ads.txt')
            : '';
    }

    public function getRobotsTxt(): string
    {
        return Storage::exists('public/robots.txt')
            ? Storage::get('public/robots.txt')
            : '';
    }

    public function saveThemeSetting(SettingRequest $request, Setting $themeSetting): array
    {
        try {
            $themeSetting->options = $this->compareAndUpdateGroupOptions(
                SettingHelper::themeOptions(),
                $themeSetting->options ?? [],
                $request->validated()
            );
            $themeSetting->save();

            return [
                'status' => 'success',
                'message' => __('status-messages.theme.update.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save theme setting.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.theme.update.failed'),
            ];
        }
    }

    public function saveGoogleSEOSetting(SettingRequest $request, Setting $googleSEOSetting): array
    {
        try {
            $googleSEOSetting->options = $this->compareAndUpdateFlatOptions(
                SettingHelper::googleSEOOptions(),
                $googleSEOSetting->options ?? [],
                $request->validated()
            );
            $googleSEOSetting->save();

            return [
                'status' => 'success',
                'message' => __('status-messages.google_seo.update.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save google seo setting.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.google_seo.update.failed'),
            ];
        }
    }

    public function saveGoogleADSetting(SettingRequest $request, Setting $googleADSetting): array
    {
        try {
            $googleADSetting->options = $this->compareAndUpdateFlatOptions(
                SettingHelper::googleADOptions(),
                $googleADSetting->options ?? [],
                $request->validated()
            );
            $googleADSetting->save();

            return [
                'status' => 'success',
                'message' => __('status-messages.google_ad.update.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save google ad setting.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.google_ad.update.failed'),
            ];
        }
    }

    public function saveNewsSetting(SettingRequest $request, Setting $newsSetting): array
    {
        try {
            $newsSetting->options = $this->compareAndUpdateFlatOptions(
                SettingHelper::newsOptions(),
                $newsSetting->options ?? [],
                $request->validated()
            );
            $newsSetting->save();

            return [
                'status' => 'success',
                'message' => __('status-messages.news_setting.update.success'),
            ];
        } catch (Exception $exception) {
            Log::error('Failed to save news setting.', [
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.news_setting.update.failed'),
            ];
        }
    }

    private static function compareAndUpdateFlatOptions(array $defaultOptions, array $currentOptions, array $validatedData): array
    {
        $options = [];

        foreach ($defaultOptions as $optionName => $defaultValue) {
            $value = array_key_exists($optionName, $currentOptions)
                ? $currentOptions[$optionName]
                : $defaultValue;

            if (array_key_exists($optionName, $validatedData)) {
                $value = $validatedData[$optionName];
            }

            $options[$optionName] = $value;
        }

        return $options;
    }

    private static function compareAndUpdateGroupOptions(array $defaultOptions, array $currentOptions, array $validatedData): array
    {
        $current = [];

        foreach ($currentOptions as $groupName => $groupOptions) {
            if (
                ! is_string($groupName)
                || ! array_key_exists($groupName, $defaultOptions)
                || ! is_array($groupOptions)
            ) {
                continue;
            }

            foreach ($groupOptions as $optionName => $optionValue) {
                if (array_key_exists($optionName, $defaultOptions[$groupName])) {
                    $current[$groupName][$optionName] = $optionValue;
                }
            }
        }

        $options = [];

        foreach ($defaultOptions as $groupName => $defaultGroupOptions) {
            $currentGroupOptions = $current[$groupName] ?? [];
            $validatedGroupOptions = is_array($validatedData[$groupName] ?? null) ? $validatedData[$groupName] : [];
            $groupOptions = [];

            foreach ($defaultGroupOptions as $optionName => $defaultValue) {
                $value = array_key_exists($optionName, $currentGroupOptions)
                    ? $currentGroupOptions[$optionName]
                    : $defaultValue;

                if (array_key_exists($optionName, $validatedGroupOptions)) {
                    $value = $validatedGroupOptions[$optionName];
                }

                $groupOptions[$optionName] = $value;
            }

            $options[$groupName] = $groupOptions;
        }

        return $options;
    }
}
