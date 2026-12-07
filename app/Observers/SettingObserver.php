<?php
namespace App\Observers;

use App\Models\Setting;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteSettingRelationsJob;

class SettingObserver
{

    public function saved(Setting $setting): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SETTING]));
    }

    public function deleted(Setting $setting): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SETTING]));
    }

    public function deleting(Setting $setting): void
    {
        DeleteSettingRelationsJob::dispatchSync($setting->id);
    }
}
