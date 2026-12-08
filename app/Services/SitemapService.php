<?php
namespace App\Services;

use App\Helpers\SystemHelper;
use App\Helpers\CacheHelper;
use App\Models\Category;
use App\Models\Contributor;
use App\Models\Event;
use App\Models\Language;
use App\Models\Location;
use App\Models\Tag;
use App\Services\Cache\CategoryCacheService;
use App\Services\Cache\ContributorCacheService;
use App\Services\Cache\EventCacheService;
use App\Services\Cache\LocationCacheService;
use App\Services\Cache\NewsCacheService;
use App\Services\Cache\PageCacheService;
use App\Services\Cache\TagCacheService;
use App\Services\SiteService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class SitemapService
{
    protected int $cachedTTL = 300;

    protected SiteService $siteService;
    public function __construct(
        SiteService $siteService
    ) {
        $this->siteService = $siteService;
    }

    public function language(string $code): Language
    {
        return $this->siteService->language($code);
    }

    public function defaultLanguage(): Language
    {
        return $this->siteService->defaultLanguage();
    }

    public function categoryBySlugTree(Language $language, string $slugTree): Category
    {
        return CategoryCacheService::getRecordBySlugTree(CacheHelper::SCOPE_SITEMAP, $language, $slugTree, null, );
    }

    public function tag(Language $language, string $slug): Tag
    {
        return TagCacheService::getRecordBySlug(CacheHelper::SCOPE_SITEMAP, $language, $slug, null);
    }

    public function locationBySlugTree(Language $language, string $slugTree): Location
    {
        return LocationCacheService::getRecordBySlugTree(CacheHelper::SCOPE_SITEMAP, $language, $slugTree, null);
    }

    public function event(Language $language, string $slug): Event
    {
        return EventCacheService::getRecordBySlug(CacheHelper::SCOPE_SITEMAP, $language, $slug, null);
    }

    public function contributor(Language $language, string $slug): Contributor
    {
        return ContributorCacheService::getRecordBySlug(CacheHelper::SCOPE_SITEMAP, $language, $slug, null);
    }

    public function getCategories(Request $request, Language $language, ): LengthAwarePaginator
    {

        return CategoryCacheService::getRecords(CacheHelper::SCOPE_SITEMAP, $request, $language, );
    }

    public function getCategoriesLastPageNo(Language $language, ): int
    {
        return CategoryCacheService::getLastPageNo(CacheHelper::SCOPE_SITEMAP, $language, );
    }

    public function getTags(Request $request, Language $language, ): LengthAwarePaginator
    {
        return TagCacheService::getRecords(CacheHelper::SCOPE_SITEMAP, $language, $request, );
    }

    public function getTagsLastPageNo(Language $language, ): int
    {
        return TagCacheService::getLastPageNo(CacheHelper::SCOPE_SITEMAP, $language, );
    }

    public function getLocations(Request $request, Language $language, ): LengthAwarePaginator
    {
        return LocationCacheService::getRecords(CacheHelper::SCOPE_SITEMAP, $request, $language, );
    }

    public function getLocationsLastPageNo(Language $language, ): int
    {
        return LocationCacheService::getLastPageNo(CacheHelper::SCOPE_SITEMAP, $language, );
    }

    public function getEvents(Request $request, Language $language, ): LengthAwarePaginator
    {
        return EventCacheService::getRecords(CacheHelper::SCOPE_SITEMAP, $request, $language, );
    }

    public function getEventsLastPageNo(Language $language, ): int
    {
        return EventCacheService::getLastPageNo(CacheHelper::SCOPE_SITEMAP, $language, );
    }

    public function getContributors(Request $request, Language $language, ): LengthAwarePaginator
    {
        return ContributorCacheService::getRecords(CacheHelper::SCOPE_SITEMAP, $request, $language, );
    }

    public function getContributorsLastPageNo(Language $language, ): int
    {
        return ContributorCacheService::getLastPageNo(CacheHelper::SCOPE_SITEMAP, $language, );
    }

    public function latestNews(Language $language, ): Collection
    {
        return NewsCacheService::getLatestRecord(CacheHelper::SCOPE_SITEMAP, $language, null, false, $this->cachedTTL);
    }

    public function getNews(Request $request, Language $language, ): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_SITEMAP, $language, $request);
    }

    public function getNewsLastPageNo(Language $language, ): int
    {
        return NewsCacheService::getLastPageNo(CacheHelper::SCOPE_SITEMAP, $language, );
    }

    public function getCategoryNews(Request $request, Language $language, Category $category, ): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_SITEMAP, $language, $request, $category);
    }

    public function getCategoryNewsLastPageNo(Request $request, Language $language, Category $category): int
    {
        return NewsCacheService::getLastPageNoByFilter(CacheHelper::SCOPE_SITEMAP, $language, $request, $category);
    }

    public function getLocationNews(Request $request, Language $language, Location $location): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_SITEMAP, $language, $request, $location);
    }

    public function getLocationNewsLastPageNo(Request $request, Language $language, Location $location): int
    {
        return NewsCacheService::getLastPageNoByFilter(CacheHelper::SCOPE_SITEMAP, $language, $request, $location);
    }

    public function getEventNews(Request $request, Language $language, Event $event): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_SITEMAP, $language, $request, $event);
    }

    public function getEventNewsLastPageNo(Request $request, Language $language, Event $event): int
    {
        return NewsCacheService::getLastPageNoByFilter(CacheHelper::SCOPE_SITEMAP, $language, $request, $event);
    }

    public function getContributorNews(Request $request, Language $language, Contributor $contributor): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_SITEMAP, $language, $request, $contributor);
    }

    public function getContributorNewsLastPageNo(Request $request, Language $language, Contributor $contributor): int
    {
        return NewsCacheService::getLastPageNoByFilter(CacheHelper::SCOPE_SITEMAP, $language, $request, $contributor);
    }

    public function getTagNews(Request $request, Language $language, Tag $tag): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_SITEMAP, $language, $request, $tag);
    }

    public function getTagNewsLastPageNo(Request $request, Language $language, Tag $tag): int
    {
        return NewsCacheService::getLastPageNoByFilter(CacheHelper::SCOPE_SITEMAP, $language, $request, $tag);
    }

    public function getPages(Request $request, Language $language, ): LengthAwarePaginator
    {
        return PageCacheService::getRecords(CacheHelper::SCOPE_SITEMAP, $request, $language);
    }

    public function getPagesLastPageNo(Language $language, ): int
    {
        return PageCacheService::getLastPageNo(CacheHelper::SCOPE_SITEMAP, $language);
    }

    public function cachedLatestNews(){
        return NewsCacheService::cachedLatestNews(CacheHelper::SCOPE_SITEMAP, false, $this->cachedTTL);
    }

    public function clearLatestNews(){
        return NewsCacheService::clearLatestNews(CacheHelper::SCOPE_SITEMAP, false);
    }
}
