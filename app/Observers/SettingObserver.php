<?php
namespace App\Observers;

use App\Helpers\ArtisanCommandHelper;
use App\Models\Setting;
use App\Services\Cache\SettingCacheService;
use App\Jobs\DeleteSettingRelationsJob;

class SettingObserver
{

    public function saved(Setting $setting): void
    {
        $this->cacheRefresh();
    }

    public function deleted(Setting $setting): void
    {
        $this->cacheRefresh();
    }

    public function deleting(Setting $setting): void
    {
        DeleteSettingRelationsJob::dispatchSync($setting->id);
    }

    private function cacheRefresh():void
    {
        ArtisanCommandHelper::configClear();
        ArtisanCommandHelper::configCache();

        SettingCacheService::clearCached();
    }
}
