<?php

namespace App\Observers;

use App\Helpers\ArtisanCommandHelper;
use App\Jobs\DeleteSettingRelationsJob;
use App\Models\Setting;
use App\Services\Cache\SettingCacheService;

class SettingObserver
{
    public function created(Setting $setting): void
    {
        SettingCacheService::clearCached();
    }

    public function updated(Setting $setting): void
    {
        $this->syncCached();
    }

    public function deleting(Setting $setting): void
    {
        DeleteSettingRelationsJob::dispatchSync($setting->id);
    }

    public function deleted(Setting $setting): void
    {
        $this->syncCached();
    }

    public function syncCached(): void
    {
        SettingCacheService::clearCached();

        ArtisanCommandHelper::configClearCache();

        ArtisanCommandHelper::configCache();
    }
}
