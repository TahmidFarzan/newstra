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
    private static int $cachedTTL = 300;

    private static int $perPage = 10;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MENU]));
    }

    public static function clearMenuItemCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MENU_ITEM]));
    }

    public static function clearMenuTypeCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MENU_TYPE]));
    }

    private static function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? static::$perPage;
    }

    private static function dbMenuBySlug(Language $language, string $slug): Menu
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

    private static function dbMenuByMenuTypeCode(Language $language, string $menuTypeCode, ): Menu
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

    private static function dbMenuItems(Language $language, Menu $menu, ?MenuItem $parentMenuItem = null, ?int $perPage = null): LengthAwarePaginator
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
            ->paginate(static::getPerPage($perPage));

        return $records;
    }

    private static function dbMenuItemBySlug(Language $language, string $slug): MenuItem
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

    public static function getMenuBySlug(string $key, Language $language, string $slug, ?int $cachedTTL = null): Menu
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
            $record = static::dbMenuBySlug($language, $slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE])
            );
        }

        return $record;
    }

    public static function getMenuByMenuTypeCode(string $key, Language $language, string $menuTypeCode, ?int $cachedTTL = null): Menu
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
            $record = static::dbMenuByMenuTypeCode($language, $menuTypeCode);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE])
            );
        }

        return $record;
    }

    public static function getMenuItemBySlug(string $key, Language $language, string $slug, ?int $cachedTTL = null): MenuItem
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
            $record = static::dbMenuItemBySlug($language, $slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_TAG])
            );
        }

        return $record;
    }

    public static function getMenuItems(string $key, Language $language, Menu $menu, ?MenuItem $parentMenuItem = null, ?int $perPage = null, ?int $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_MENU, 'menu-items', [
            'language' => $language->id,
            'menu' => $menu->id,
            'parent' => $parentMenuItem?->id,
            'per_page' => static::getPerPage($perPage),
            'page' => request()->input('page', 1),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_TAG])
        );

        if (! $records) {
            $records = static::dbMenuItems($language, $menu, $parentMenuItem, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_MENU, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MENU_ITEM, CacheHelper::MODEL_MENU_TYPE, CacheHelper::MODEL_PAGE, CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_TAG])
            );
        }

        return $records;
    }
}
