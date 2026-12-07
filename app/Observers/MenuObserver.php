<?php
namespace App\Observers;

use App\Models\Menu;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteMenuRelationsJob;

class MenuObserver
{

    public function saved(Menu $menu): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MENU]));
    }

    public function deleted(Menu $menu): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MENU]));
    }

    public function deleting(Menu $menu): void
    {
        DeleteMenuRelationsJob::dispatchSync($menu->id);
    }
}
