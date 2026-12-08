<?php
namespace App\Observers;

use App\Models\Trend;
use App\Services\Cache\TrendCacheService;
use App\Jobs\DeleteTrendRelationsJob;

class TrendObserver
{

    public function saved(Trend $trend): void
    {
        TrendCacheService::clearCached();
    }

    public function deleted(Trend $trend): void
    {
        TrendCacheService::clearCached();
    }

    public function deleting(Trend $trend): void
    {
        DeleteTrendRelationsJob::dispatchSync($trend->id);
    }
}
