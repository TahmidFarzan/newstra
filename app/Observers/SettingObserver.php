<?php

namespace App\Observers;


use App\Models\Setting;
use Illuminate\Support\Str;
use App\Jobs\DeleteSettingRelationsJob;
use App\Services\Cache\SettingCacheService;

class SettingObserver
{
    protected SettingCacheService $settingCacheService;

    public function __construct(SettingCacheService $settingCacheService)
    {
        $this->settingCacheService = $settingCacheService;
    }

    public function created(Setting $setting): void
    {
        $this->settingCacheService->clearCached();
    }

    public function updated(Setting $setting): void
    {
        $this->settingCacheService->clearCached();
    }

    public function deleting(Setting $setting): void
    {
        DeleteSettingRelationsJob::dispatchSync($setting->id);
        $this->settingCacheService->clearCached();
    }
}
