<?php
namespace App\Observers;

use App\Models\MenuType;
use App\Services\Cache\MenuCacheService;

class MenuTypeObserver
{

    public function saved(MenuType $menutype): void
    {
        MenuCacheService::clearMenuTypeCached();
    }

    public function deleted(MenuType $menutype): void
    {
        MenuCacheService::clearMenuTypeCached();
    }

}
