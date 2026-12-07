<?php
namespace App\Observers;

use App\Models\MenuType;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;

class MenuTypeObserver
{

    public function saved(MenuType $menutype): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MENU_TYPE]));
    }

    public function deleted(MenuType $menutype): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MENU_TYPE]));
    }

}
