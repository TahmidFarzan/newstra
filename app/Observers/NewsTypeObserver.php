<?php

namespace App\Observers;

use App\Models\NewsType;
use App\Services\Cache\NewsTypeCacheService;

class NewsTypeObserver
{
    public function saved(NewsType $newsType): void
    {
        NewsTypeCacheService::clearCached();
    }

    public function deleted(NewsType $newsType): void
    {
        NewsTypeCacheService::clearCached();
    }
}
