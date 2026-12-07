<?php
namespace App\Observers;

use App\Models\NewsPlacement;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;

class NewsPlacementObserver
{

    public function saved(NewsPlacement $menu): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS_PLACEMENT]));
    }

    public function deleted(NewsPlacement $menu): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS_PLACEMENT]));
    }
}
