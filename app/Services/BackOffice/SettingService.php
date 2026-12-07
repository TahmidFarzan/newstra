<?php

namespace App\Services\BackOffice;

use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use App\Helpers\SettingHelper;
use App\Helpers\ArtisanCommandHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class SettingService
{
        public function new(): Setting
    {
        return new Setting();
    }

    public function find(string $slug): Setting
    {
        return Setting::with([
            'activityLogs' => fn($query) => $query->latest()->limit(10),
            'activityLogs.causer',

            'latestActivityLog',
            'latestActivityLog.causer',
        ])->where('slug', $slug)->firstOrFail();
    }

    public function findByName(string $name): Setting
    {
        return Setting::with([
            'activityLogs' => fn($query) => $query->latest()->limit(10),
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
            $themeSetting->options = $this->compareAndUpdateThemeOptions($themeSetting->options ?? [], $request->validated());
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

    private static function compareAndUpdateThemeOptions(array $currentOptions, array $validatedData): array
    {
        foreach (SettingHelper::themeOptions() as $groupName => $defaultOptions) {
            $groupIndex = null;

            foreach ($currentOptions as $index => $group) {
                if (($group['name'] ?? null) === $groupName) {
                    $groupIndex = $index;
                    break;
                }
            }

            if ($groupIndex === null) {
                $currentOptions[] = [
                    'name' => $groupName,
                    'options' => [],
                ];
                $groupIndex = array_key_last($currentOptions);
            }

            $options = $currentOptions[$groupIndex]['options'] ?? [];

            foreach ($defaultOptions as $optionName => $defaultValue) {
                if (! array_key_exists($optionName, $options)) {
                    $options[$optionName] = ['value' => $defaultValue];
                }
            }

            foreach ($options as $optionName => $option) {
                if (! is_array($option) || ! array_key_exists('value', $option)) {
                    $options[$optionName] = ['value' => $option];
                }
            }

            foreach ($options as $optionName => &$option) {
                $requestKey = str_replace('-', '_', $optionName);

                if (array_key_exists($requestKey, $validatedData)) {
                    $option['value'] = $validatedData[$requestKey];
                }
            }

            unset($option);

            $currentOptions[$groupIndex]['options'] = $options;
        }

        return array_values($currentOptions);
    }

    public function saveGoogleSEOSetting(SettingRequest $request, Setting $googleSEOSetting): array
    {
        try {
            $googleSEOSetting->options = $this->compareAndUpdateGoogleSEOOptions($googleSEOSetting->options ?? [], $request->validated());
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

    private static function compareAndUpdateGoogleSEOOptions(array $currentOptions, array $validatedData): array
    {
        $options = [];

        foreach (SettingHelper::googleSEOOptions() as $optionName => $defaultValue) {
            $options[$optionName] = array_key_exists($optionName, $currentOptions)
                ? $currentOptions[$optionName]
                : ['value' => $defaultValue];
        }

        foreach ($currentOptions as $optionName => $option) {
            if (! array_key_exists($optionName, $options)) {
                $options[$optionName] = $option;
            }
        }

        foreach ($options as $optionName => $option) {
            if (! is_array($option) || ! array_key_exists('value', $option)) {
                $options[$optionName] = ['value' => $option];
            }
        }

        foreach ($options as $optionName => &$option) {
            $requestKey = str_replace('-', '_', $optionName);

            if (array_key_exists($requestKey, $validatedData)) {
                $option['value'] = $validatedData[$requestKey];
            }
        }

        unset($option);

        return $options;
    }
}
