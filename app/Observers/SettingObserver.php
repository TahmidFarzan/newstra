<?php
namespace App\Observers;

use App\Models\Setting;
use App\Services\Cache\SettingCacheService;
use App\Jobs\DeleteSettingRelationsJob;

class SettingObserver
{

    public function saved(Setting $setting): void
    {
        SettingCacheService::clearCached();
    }

    public function deleted(Setting $setting): void
    {
        SettingCacheService::clearCached();
    }

    public function deleting(Setting $setting): void
    {
        DeleteSettingRelationsJob::dispatchSync($setting->id);
    }
}
