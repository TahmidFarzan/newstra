<?php
namespace App\Observers;

use App\Models\Menu;
use App\Services\Cache\MenuCacheService;
use App\Jobs\DeleteMenuRelationsJob;

class MenuObserver
{

    public function saved(Menu $menu): void
    {
        MenuCacheService::clearCached();
    }

    public function deleted(Menu $menu): void
    {
        MenuCacheService::clearCached();
    }

    public function deleting(Menu $menu): void
    {
        DeleteMenuRelationsJob::dispatchSync($menu->id);
    }
}
