<?php

namespace App\Services;

use App\Helpers\SettingHelper;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Helpers\GoogleAdHelper;
use App\Helpers\MenuHelper;
use App\Helpers\SystemHelper;
use App\Models\Language;
use App\Models\MenuItem;
use App\Models\Setting;
use App\Services\Cache\GoogleAdCacheService;
use App\Services\Cache\MenuCacheService;
use App\Services\Cache\NewsCacheService;
use App\Services\Cache\SettingCacheService;
use App\Services\Cache\LanguageCacheService;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SiteService
{
    protected int $cachedTTL = 300;

    protected MenuCacheService $menuCacheService;

    protected NewsCacheService $newsCacheService;

    protected SettingCacheService $settingCacheService;

    protected GoogleAdCacheService $googleAdCacheService;

    protected LanguageCacheService $languageCacheService;

    public function __construct(
        MenuCacheService $menuCacheService,
        NewsCacheService $newsCacheService,
        SettingCacheService $settingCacheService,
        GoogleAdCacheService $googleAdCacheService,
        LanguageCacheService $languageCacheService
    ) {
        $this->menuCacheService          = $menuCacheService;
        $this->newsCacheService          = $newsCacheService;
        $this->settingCacheService = $settingCacheService;
        $this->googleAdCacheService = $googleAdCacheService;
        $this->languageCacheService = $languageCacheService;
    }

    public function language(string $code): Language
    {
        $language = $this->languageCacheService->getRecordByCodeFirst(CacheHelper::RESOURCE_LAYOUT, $code, $this->cachedTTL);
        if (! $language) {
            return $this->defaultLanguage();
        }

        return $language;
    }

    public function defaultLanguage(): Language
    {
        return $this->languageCacheService->getRecordByDefault(CacheHelper::RESOURCE_LAYOUT, $this->cachedTTL);
    }

    public function menuItem(Language $language, string $slug): MenuItem
    {
        return $this->menuCacheService->getMenuItemBySlug(CacheHelper::RESOURCE_LAYOUT, $language, $slug, $this->cachedTTL);
    }

    public function menuHeaderMenuMenuItems(Language $language): array
    {
        $menu  = $this->menuCacheService->getMenuByMenuTypeCode(CacheHelper::RESOURCE_LAYOUT, $language, MenuHelper::MENU_TYPE_HEADER, $this->cachedTTL);
        $query = $this->menuCacheService->getMenuItems(CacheHelper::RESOURCE_LAYOUT, $language, $menu, null, 10, $this->cachedTTL);

        $list = $query->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $query->total(),
            'current_page' => $query->currentPage(),
            'last_page'    => $query->lastPage(),
            'per_page'     => $query->perPage(),
        ];

        return $data;
    }

    public function menuOffCanvasMenuMenuItems(Language $language): array
    {
        $menu  = $this->menuCacheService->getMenuByMenuTypeCode(CacheHelper::RESOURCE_LAYOUT, $language, MenuHelper::MENU_TYPE_OFFCANVAS, $this->cachedTTL);
        $query = $this->menuCacheService->getMenuItems(CacheHelper::RESOURCE_LAYOUT, $language, $menu, null, 20, $this->cachedTTL);

        $list = $query->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $query->total(),
            'current_page' => $query->currentPage(),
            'last_page'    => $query->lastPage(),
            'per_page'     => $query->perPage(),
        ];

        return $data;
    }

    public function menuTopbarMenuMenuItems(Language $language): array
    {
        $menu  = $this->menuCacheService->getMenuByMenuTypeCode(CacheHelper::RESOURCE_LAYOUT, $language, MenuHelper::MENU_TYPE_TOPBAR, $this->cachedTTL);
        $query = $this->menuCacheService->getMenuItems(CacheHelper::RESOURCE_LAYOUT, $language, $menu, null, 20, $this->cachedTTL);

        $list = $query->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $query->total(),
            'current_page' => $query->currentPage(),
            'last_page'    => $query->lastPage(),
            'per_page'     => $query->perPage(),
        ];

        return $data;
    }

    public function menuFooterMenuMenuItems(Language $language): array
    {
        $menu  = $this->menuCacheService->getMenuByMenuTypeCode(CacheHelper::RESOURCE_LAYOUT, $language, MenuHelper::MENU_TYPE_FOOTER, $this->cachedTTL);
        $query = $this->menuCacheService->getMenuItems(CacheHelper::RESOURCE_LAYOUT, $language, $menu, null, 20, $this->cachedTTL);

        $list = $query->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $query->total(),
            'current_page' => $query->currentPage(),
            'last_page'    => $query->lastPage(),
            'per_page'     => $query->perPage(),
        ];

        return $data;
    }

    public function menuItemSubMenuItems(MenuItem $menuItem): array
    {
        $records = $this->menuCacheService->getMenuItems(CacheHelper::RESOURCE_LAYOUT, $menuItem->language, $menuItem->menu, $menuItem, 10, $this->cachedTTL);

        $list = $records->getCollection()->map(fn($row) => [
            'id'              => $row->id,
            'name'            => $row->name,
            'slug'            => $row->slug,
            'parent'          => $row->parent,
            'has_descendants' => $row->has_descendants,
            'public_url'      => $row->public_url,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
            'per_page'     => $records->perPage(),
        ];

        return $data;
    }

    public function settings(): Collection
    {
        return $this->settingCacheService->getSettings(
            CacheHelper::RESOURCE_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function themeSetting(): Setting
    {
        return $this->settingCacheService->getSettingByName(
            CacheHelper::RESOURCE_LAYOUT,
            SettingHelper::NAME_THEME_SETTING,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function themeGoogleSEOSetting()
    {
        return $this->settingCacheService->getSettingByName(
            CacheHelper::RESOURCE_LAYOUT,
            SettingHelper::NAME_GOOGLE_SEO_SETTING,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function settingThemeGoogleAd()
    {
        return $this->settingCacheService->getSettingForThemeGoogleAd(
            CacheHelper::RESOURCE_LAYOUT,
            CacheServerHelper::sixHoursInSecond
        );
    }

    public function breakingNews(Request $request, Language $language): CursorPaginator
    {
        return $this->newsCacheService->getBreakingNews(
            CacheHelper::RESOURCE_SITE,
            $language,
            $request,
            10,
            $this->cachedTTL
        );
    }

    public function getGoogleAd(Request $request): Collection
    {
        $page     = $request->input('page', GoogleAdHelper::PAGE_HOME);
        $type     = $request->input('type', GoogleAdHelper::TYPE_SECTION);
        $placement = null;

        if ($request->filled('placement') && !($type == GoogleAdHelper::TYPE_POPUP)) {
            $placement = $request->input('placement');
        }

        return $this->googleAdCacheService->getGoogleAdsByTypeAndPlacement(
            CacheHelper::RESOURCE_LAYOUT,
            $page,
            $type,
            $placement,
            $this->cachedTTL
        );
    }

    public function languages(Request $request): array
    {
        $records = $this->languageCacheService->getRecords(CacheHelper::RESOURCE_LAYOUT, $request, $this->cachedTTL);

        $list = $records->map(fn($row) => [
            'id'     => $row->id,
            'name'   => $row->name,
            'code'   => $row->code,
            'locale' => $row->locale,
            'slug'   => $row->slug,
        ]);

        $data = [
            'items'        => $list,
            'total'        => $records->total(),
            'current_page' => $records->currentPage(),
            'last_page'    => $records->lastPage(),
            'per_page'     => $records->perPage(),
        ];

        return $data;
    }
}
