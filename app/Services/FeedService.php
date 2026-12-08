<?php
namespace App\Services;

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
use App\Services\Cache\TagCacheService;
use App\Services\SiteService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class FeedService
{
    private int $cachedTTL = 300;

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
        return CategoryCacheService::getRecordBySlugTree(CacheHelper::SCOPE_FEED, $language, $slugTree);
    }

    public function locationBySlugTree(Language $language, string $slugTree): Location
    {
        return LocationCacheService::getRecordBySlugTree(CacheHelper::SCOPE_FEED, $language, $slugTree);
    }

    public function event(Language $language, string $slug): Event
    {
        return EventCacheService::getRecordBySlug(CacheHelper::SCOPE_FEED, $language, $slug);
    }

    public function tag(Language $language, string $slug): Tag
    {
        return TagCacheService::getRecordBySlug(CacheHelper::SCOPE_SITEMAP, $language, $slug);
    }

    public function contributor(Language $language, string $slug): Contributor
    {
        return ContributorCacheService::getRecordBySlug(CacheHelper::SCOPE_FEED, $language, $slug);
    }

    public function latestNews(Language $language): Collection
    {
        return NewsCacheService::getLatestRecord(CacheHelper::SCOPE_FEED, $language, null, false, $this->cachedTTL);
    }

    public function getNews(Request $request, Language $language, ): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_FEED, $language, $request);
    }

    public function getNewsLastPageNo(Language $language, ): int
    {
        return NewsCacheService::getLastPageNo(CacheHelper::SCOPE_FEED, $language, );
    }

    public function getCategoryNews(Request $request, Language $language, Category $category): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_FEED, $language, $request, $category);
    }

    public function getLocationNews(Request $request, Language $language, Location $location): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_FEED, $language, $request, $location);
    }

    public function getEventNews(Request $request, Language $language, Event $event): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_FEED, $language, $request, $event);
    }

    public function getTagNews(Request $request, Language $language, Tag $tag): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_FEED, $language, $request, $tag);
    }

    public function getContributorNews(Request $request, Language $language, Contributor $contributor): Collection
    {
        return NewsCacheService::getRecordsLimit(CacheHelper::SCOPE_FEED, $language, $request, $contributor);
    }

    public function cachedLatestNews(){
        return NewsCacheService::cachedLatestNews(CacheHelper::SCOPE_FEED, false, $this->cachedTTL);
    }

    public function clearLatestNews(){
        return NewsCacheService::clearLatestNews(CacheHelper::SCOPE_FEED, false);
    }
}
