<?php

namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\NewsType;

class NewsTypeObserver
{
    public function saved(NewsType $newsType): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE]));
    }

    public function deleted(NewsType $newsType): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE]));
    }
}
