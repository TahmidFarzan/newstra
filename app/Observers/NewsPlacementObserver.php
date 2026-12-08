<?php
namespace App\Observers;

use App\Models\NewsPlacement;
use App\Services\Cache\NewsCacheService;

class NewsPlacementObserver
{

    public function saved(NewsPlacement $menu): void
    {
        NewsCacheService::clearNewsPlacementCached();
    }

    public function deleted(NewsPlacement $menu): void
    {
        NewsCacheService::clearNewsPlacementCached();
    }
}
