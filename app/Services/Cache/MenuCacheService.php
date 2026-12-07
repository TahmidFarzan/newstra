<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Language;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Pagination\LengthAwarePaginator;

class MenuCacheService
{
    private int $cachedTTL = 300;

    private int $perPage = 10;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MENU]));
    }

    private function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function dbMenuBySlug(Language $language, string $slug): Menu
    {
        $record = Menu::with([
            'menuType',
            'language',
            'menuItems',
        ]);

        if ($language && $language?->id) {
            $record = $record->where('language_id', $language->id);
        }
        $record = $record->where('slug', $slug)->firstOrFail();

        return $record;
    }

    private function dbMenuByMenuTypeCode(Language $language, string $menuTypeCode, ): Menu
    {
        $record = Menu::with([
            'menuType',
            'language',
            'menuItems',
        ]);

        if ($language && $language?->id) {
            $record = $record->where('language_id', $language->id);
        }
        $record = $record->whereRelation('menuType', 'name', $menuTypeCode)->firstOrFail();

        return $record;
    }

    private function dbMenuItems(Language $language, Menu $menu, ?MenuItem $parentMenuItem = null, ?int $perPage = null): LengthAwarePaginator
    {
        $records = MenuItem::with([
            'model',
            'language',
            'menu',
            'menu.menuType',
            'menu.language',
        ]);

        if ($parentMenuItem && $parentMenuItem?->id) {
            $records = $records->where('parent_id', $parentMenuItem?->id);
        } else {
            $records = $records->whereNull('parent_id');
        }

        if ($menu && $menu?->id) {
            $records = $records->where('menu_id', $menu->id);
        }

        if ($language && $language?->id) {
            $records = $records->where('language_id', $language->id);
        }

        $records = $records->orderBy('position', 'asc')
            ->orderBy('id', 'asc')
            ->paginate($this->getPerPage($perPage));

        return $records;
    }

    private function dbMenuItemBySlug(Language $language, string $slug): MenuItem
    {
        $record = MenuItem::with([
            'model',
            'language',
            'menu',
            'menu.menuType',
            'menu.language',
        ]);
        if ($language && $language?->id) {
            $record = $record->where('language_id', $language->id);
        }
        $record = $record->where('slug', $slug)->firstOrFail();

        return $record;
    }

    public function getMenuBySlug(string $key, Language $language, string $slug, ?int $cachedTTL = null): Menu
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU, 'menu-by-slug', [
            'language' => $language->id,
            'slug' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE])
        );

        if (! $record) {
            $record = $this->dbMenuBySlug($language, $slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE])
            );
        }

        return $record;
    }

    public function getMenuByMenuTypeCode(string $key, Language $language, string $menuTypeCode, ?int $cachedTTL = null): Menu
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU, 'menu-by-type-code', [
            'language' => $language->id,
            'menu_type_code' => $menuTypeCode,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE])
        );

        if (! $record) {
            $record = $this->dbMenuByMenuTypeCode($language, $menuTypeCode);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE])
            );
        }

        return $record;
    }

    public function getMenuItemBySlug(string $key, Language $language, string $slug, ?int $cachedTTL = null): MenuItem
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU, 'menu-item-by-slug', [
            'language' => $language->id,
            'slug' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_TAG])
        );

        if (! $record) {
            $record = $this->dbMenuItemBySlug($language, $slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_TAG])
            );
        }

        return $record;
    }

    public function getMenuItems(string $key, Language $language, Menu $menu, ?MenuItem $parentMenuItem = null, ?int $perPage = null, ?int $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU, 'menu-items', [
            'language' => $language->id,
            'menu' => $menu->id,
            'parent' => $parentMenuItem?->id,
            'per_page' => $this->getPerPage($perPage),
            'page' => request()->input('page', 1),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_TAG])
        );

        if (! $records) {
            $records = $this->dbMenuItems($language, $menu, $parentMenuItem, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_TAG])
            );
        }

        return $records;
    }
}
