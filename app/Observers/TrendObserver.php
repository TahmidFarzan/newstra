<?php
namespace App\Observers;

use App\Models\Trend;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteTrendRelationsJob;

class TrendObserver
{

    public function saved(Trend $trend): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_TREND]));
    }

    public function deleted(Trend $trend): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_TREND]));
    }

    public function deleting(Trend $trend): void
    {
        DeleteTrendRelationsJob::dispatchSync($trend->id);
    }
}
