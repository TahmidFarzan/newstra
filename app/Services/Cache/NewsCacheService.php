<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\BreakingNews;
use App\Models\Category;
use App\Models\Contributor;
use App\Models\Event;
use App\Models\Language;
use App\Models\Location;
use App\Models\News;
use App\Models\NewsPlacement;
use App\Models\NewsType;
use App\Models\Tag;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;

class NewsCacheService
{
    private static int $perPage = 5000;

    private static int $limit = 1000;

    private static int $cachedTTL = 86400;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS]));
    }

    public static function clearBreakingNewsCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_BREAKING_NEWS]));
    }

    public static function clearNewsPlacementCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS_PLACEMENT]));
    }

    public static function clearPopularNewsCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::TAG_NEWS_POPULAR]));
    }

    private static function perPage(?int $perPage = null): int
    {
        return $perPage ?? static::$perPage;
    }

    private static function cacheTags(bool $includeRelationships = true, array $dependencies = []): array
    {
        $tags = [
            CacheHelper::MODEL_NEWS,
            CacheHelper::MODEL_LANGUAGE,
        ];

        if ($includeRelationships) {
            $tags = array_merge($tags, [
                CacheHelper::MODEL_CATEGORY,
                CacheHelper::MODEL_CONTRIBUTOR,
                CacheHelper::MODEL_EVENT,
                CacheHelper::MODEL_LOCATION,
                CacheHelper::MODEL_NEWS_TYPE,
                CacheHelper::MODEL_TAG,
                CacheHelper::MODEL_TREND,
                CacheHelper::MODEL_NEWS_PLACEMENT,
                CacheHelper::MODEL_MEDIA,
            ]);
        }

        return CacheHelper::tags(array_merge($tags, $dependencies));
    }

    private static function filterRequestFingerprint(Request $request, array $parameters, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null): ?string
    {
        $modelParameter = match (true) {
            $filterModel instanceof NewsType => 'news_type_id',
            $filterModel instanceof Category => 'category_id',
            $filterModel instanceof Event => 'event_id',
            $filterModel instanceof Location => 'location_id',
            $filterModel instanceof Tag => 'tag_id',
            $filterModel instanceof Contributor => 'contributor_id',
            default => null,
        };

        if ($modelParameter !== null && $filterModel?->id) {
            $parameters = array_values(array_diff($parameters, [$modelParameter]));
        }

        return CacheHelper::requestFingerprint($request, only: $parameters);
    }

    private static function dbRecordsGeneralQuery(Language $language): Builder
    {
        $records = News::where('is_published', true);
        if ($language && $language?->id) {
            $records = $records->where('language_id', $language->id);
        }

        return $records;
    }

    private static function dbRecords(Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, ?int $perPage = null, bool $isCursorPaginate = false): LengthAwarePaginator | CursorPaginator
    {
        $request ??= request();
        $sPerPage = static::perPage($request->input('per_page', $perPage));

        $records = News::with([
            'newsType',
            'language',
            'category',
            'tags',
            'contributors',
            'event',
            'location',
            'featureImage',
            'featureImageMobile',
        ])->where('is_published', true);

        if (
            ($filterModel instanceof NewsType && $filterModel->id) ||
            $request->filled('news_type_id')
        ) {
            $newsTypeId = $filterModel instanceof NewsType
                ? $filterModel->id
                : $request->input('news_type_id');

            $records = $records->where('news_type_id', $newsTypeId);
        }

        if (
            ($filterModel instanceof Category && $filterModel->id) ||
            $request->filled('category_id')
        ) {
            $categoryId = $filterModel instanceof Category
                ? $filterModel->id
                : $request->input('category_id');

            $categoryIds = [$categoryId];

            $category = categoryCacheService::getRecordById(
                CacheHelper::MODEL_NEWS,
                $language,
                $categoryId,

                static::$cachedTTL
            );

            if ($category) {
                foreach ($category->children as $child) {
                    $categoryIds[] = $child->id;
                }
            }

            $records = $records->whereIn('category_id', $categoryIds);
        }

        if (
            ($filterModel instanceof Event && $filterModel->id) ||
            $request->filled('event_id')
        ) {
            $eventId = $filterModel instanceof Event
                ? $filterModel->id
                : $request->input('event_id');

            $records = $records->where('event_id', $eventId);
        }

        if (
            ($filterModel instanceof Location && $filterModel->id) ||
            $request->filled('location_id')
        ) {
            $locationId = $filterModel instanceof Location
                ? $filterModel->id
                : $request->input('location_id');

            $locationIds = [$locationId];

            $location = locationCacheService::getRecordById(
                CacheHelper::MODEL_NEWS,
                $language,
                $locationId,
                static::$cachedTTL
            );

            if ($location) {
                foreach ($location->children as $child) {
                    $locationIds[] = $child->id;
                }
            }

            $records = $records->whereIn('location_id', $locationIds);
        }

        if (
            ($filterModel instanceof Tag && $filterModel->id) ||
            $request->filled('tag_id')
        ) {
            $tagId = $filterModel instanceof Tag
                ? $filterModel->id
                : $request->input('tag_id');

            $records = $records->whereHas('tags', function (Builder $query) use ($tagId) {
                $query->where('id', $tagId);
            });
        }

        if (
            ($filterModel instanceof Contributor && $filterModel->id) ||
            $request->filled('contributor_id')
        ) {
            $contributorId = $filterModel instanceof Contributor
                ? $filterModel->id
                : $request->input('contributor_id');

            $records = $records->whereHas('contributors', function (Builder $query) use ($contributorId) {
                $query->where('id', $contributorId);
            });
        }

        if ($language?->id) {
            $records = $records->where('language_id', $language->id);
        }

        $records = $records
            ->orderByDesc('id')
            ->orderByDesc('created_at');

        if ($isCursorPaginate) {
            return $records
                ->cursorPaginate($sPerPage)
                ->withQueryString();
        }

        return $records
            ->paginate($sPerPage);
    }

    private static function dbRecordsLimit(Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, int $limit = 4): EloquentCollection
    {
        $request ??= request();

        $records = News::with(['newsType', 'language', 'category', 'tags', 'contributors', 'event', 'location', 'featureImage', 'featureImageMobile'])
            ->where('is_published', true);

        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }
        if (
            ($filterModel instanceof NewsType && $filterModel->id) ||
            $request->filled('news_type_id')
        ) {
            $newsTypeId = $filterModel instanceof NewsType
                ? $filterModel->id
                : $request->input('news_type_id');

            $records = $records->where('news_type_id', $newsTypeId);
        }

        if (
            ($filterModel instanceof Category && $filterModel->id) ||
            $request->filled('category_id')
        ) {
            $categoryId = $filterModel instanceof Category
                ? $filterModel->id
                : $request->input('category_id');

            $categoryIds = [$categoryId];

            $category = categoryCacheService::getRecordById(
                CacheHelper::MODEL_NEWS,
                $language,
                $categoryId,

                static::$cachedTTL
            );

            if ($category) {
                foreach ($category->children as $child) {
                    $categoryIds[] = $child->id;
                }
            }

            $records = $records->whereIn('category_id', $categoryIds);
        }

        if (
            ($filterModel instanceof Event && $filterModel->id) ||
            $request->filled('event_id')
        ) {
            $eventId = $filterModel instanceof Event
                ? $filterModel->id
                : $request->input('event_id');

            $records = $records->where('event_id', $eventId);
        }

        if (
            ($filterModel instanceof Location && $filterModel->id) ||
            $request->filled('location_id')
        ) {
            $locationId = $filterModel instanceof Location
                ? $filterModel->id
                : $request->input('location_id');

            $locationIds = [$locationId];

            $location = locationCacheService::getRecordById(
                CacheHelper::MODEL_NEWS,
                $language,
                $locationId,

                static::$cachedTTL
            );

            if ($location) {
                foreach ($location->children as $child) {
                    $locationIds[] = $child->id;
                }
            }

            $records = $records->whereIn('location_id', $locationIds);
        }

        if (
            ($filterModel instanceof Tag && $filterModel->id) ||
            $request->filled('tag_id')
        ) {
            $tagId = $filterModel instanceof Tag
                ? $filterModel->id
                : $request->input('tag_id');

            $records = $records->whereHas('tags', function (Builder $query) use ($tagId) {
                $query->where('id', $tagId);
            });
        }

        if (
            ($filterModel instanceof Contributor && $filterModel->id) ||
            $request->filled('contributor_id')
        ) {
            $contributorId = $filterModel instanceof Contributor
                ? $filterModel->id
                : $request->input('contributor_id');

            $records = $records->whereHas('contributors', function (Builder $query) use ($contributorId) {
                $query->where('id', $contributorId);
            });
        }

        $records = $records->orderBy('id', 'desc')
            ->limit($limit)
            ->get();

        return $records;
    }

    private static function dbRecordsLimitAccrodingNewsPlacement(Language $language, ?string $pageName = null, ?string $pageSection = null, ?Category $category = null, int $limit = 4): EloquentCollection
    {
        $newsPlacementTable = (new NewsPlacement)->getTable();

        $records = News::with([
            'newsType',
            'language',
            'category',

            'event',
            'location',

            'tags',
            'tags.trend',

            'contributors',

            'featureImage',
            'featureImageMobile',
        ]);

        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        $records = $records->withWhereHas('newsPlacements', function ($query) use ($category, $pageName, $pageSection) {
            $query->where('category_id', $category?->id)
                ->where('page', $pageName)
                ->where('page_section', $pageSection);
        });

        $records = $records->orderBy(
            NewsPlacement::query()
                ->select('position')
                ->where('language_id', $language->id)
                ->whereColumn("{$newsPlacementTable}.news_id", 'news.id')
                ->where('category_id', $category?->id)
                ->where('page', $pageName)
                ->where('page_section', $pageSection)
                ->limit(1),
            'asc'
        )
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        return $records;
    }

    private static function dbLatest(Language $language, ?int $limit = null, bool $isCursorPaginate = false): EloquentCollection | CursorPaginator
    {
        $limit = $limit ?? static::$limit;

        $records = News::with([
            'newsType',
            'language',
            'category',

            'event',
            'location',

            'tags',
            'tags.trend',

            'contributors',

            'featureImage',
            'featureImageMobile',
        ])->where('is_published', true)
            ->orderBy('id', 'desc');

        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        if ($isCursorPaginate) {
            return $records
                ->cursorPaginate($limit)
                ->withQueryString();
        }

        $records = $records->limit($limit)
            ->get();

        return $records;
    }

    private static function dbPopuler(Language $language, ?int $limit = null,): EloquentCollection
    {
        $limit = $limit ?? static::$limit;

        $records = News::with([
            'newsType',
            'language',
            'category',

            'event',
            'location',

            'tags',
            'tags.trend',

            'contributors',

            'featureImage',
            'featureImageMobile',
        ])->where('is_published', true)
            ->whereBetween('created_at', [
                now()->subDays(7),
                now(),
            ])
            ->where('hit_count', '>', 0);

        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        $records = $records
            ->orderByDesc('hit_count')
            ->orderByDesc('id')
            ->orderByDesc('created_at');

        $records = $records
            ->limit($limit)
            ->get();

        return $records;
    }

    private static function dbLastPageNo(Language $language, ?int $perPage = null): int
    {
        $perPage = static::perPage($perPage);

        return (int) ceil(static::dbRecordsGeneralQuery($language)->count() / $perPage);
    }

    private static function dbLastPageNoFilter(Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, ?int $perPage = null): int
    {

        $request ??= request();
        $perPage = static::perPage($request->input('per_page', $perPage));

        $records = static::dbRecordsGeneralQuery($language);

        if (
            ($filterModel instanceof NewsType && $filterModel->id) ||
            $request->filled('news_type_id')
        ) {
            $newsTypeId = $filterModel instanceof NewsType
                ? $filterModel->id
                : $request->input('news_type_id');

            $records->where('news_type_id', $newsTypeId);
        }

        if (
            ($filterModel instanceof Category && $filterModel->id) ||
            $request->filled('category_id')
        ) {
            $categoryId = $filterModel instanceof Category
                ? $filterModel->id
                : $request->input('category_id');

            $categoryIds = [$categoryId];

            $category = categoryCacheService::getRecordById(
                CacheHelper::MODEL_NEWS,
                $categoryId,
                $language,
                static::$cachedTTL
            );

            if ($category) {
                foreach ($category->children as $child) {
                    $categoryIds[] = $child->id;
                }
            }

            $records->whereIn('category_id', $categoryIds);
        }

        if (
            ($filterModel instanceof Event && $filterModel->id) ||
            $request->filled('event_id')
        ) {
            $eventId = $filterModel instanceof Event
                ? $filterModel->id
                : $request->input('event_id');

            $records->where('event_id', $eventId);
        }

        if (
            ($filterModel instanceof Location && $filterModel->id) ||
            $request->filled('location_id')
        ) {
            $locationId = $filterModel instanceof Location
                ? $filterModel->id
                : $request->input('location_id');

            $locationIds = [$locationId];

            $location = locationCacheService::getRecordById(
                CacheHelper::MODEL_NEWS,
                $locationId,
                $language,
                static::$cachedTTL
            );

            if ($location) {
                foreach ($location->children as $child) {
                    $locationIds[] = $child->id;
                }
            }

            $records->whereIn('location_id', $locationIds);
        }

        if (
            ($filterModel instanceof Tag && $filterModel->id) ||
            $request->filled('tag_id')
        ) {
            $tagId = $filterModel instanceof Tag
                ? $filterModel->id
                : $request->input('tag_id');

            $records->whereHas('tags', function (Builder $query) use ($tagId) {
                $query->where('id', $tagId);
            });
        }

        if (
            ($filterModel instanceof Contributor && $filterModel->id) ||
            $request->filled('contributor_id')
        ) {
            $contributorId = $filterModel instanceof Contributor
                ? $filterModel->id
                : $request->input('contributor_id');

            $records->whereHas('contributors', function (Builder $query) use ($contributorId) {
                $query->where('id', $contributorId);
            });
        }

        return (int) ceil($records->count() / $perPage);
    }

    private static function dbRecordByIdOrSlug(Language $language, string | int $idOrSlug,): News
    {
        $record = News::with([
            'newsType',
            'language',
            'category',
            'event',
            'tags',
            'location',
            'contributors',
            'featureImage',
            'featureImageMobile',
            'galleryImages',

            'relevantNews' => function ($query) {
                $query->latest('news.created_at')->limit(4);
            },

            'relevantNews.category',

            'relatedNews'  => function ($query) {
                $query->latest('news.created_at')->limit(4);
            },
            'relatedNews.category',
        ]);

        if ($language && $language?->id) {
            $record = $record->where('language_id', $language?->id);
        }

        $record = $record
            ->where('is_published', true)
            ->where('slug', $idOrSlug)
            ->orWhere('id', $idOrSlug)
            ->firstOrFail();

        return $record;
    }

    private static function dbBreakingNews(Language $language, ?Request $request = null, int $perPage = 10): CursorPaginator
    {
        $records = BreakingNews::with(
            'news',
            'news.category',
            'news.language',
            'news.newsType',
        );

        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
            $records = $records->whereRelation('news', 'language_id', $language?->id);
        }

        $records = $records
            ->where('is_published', true)
            ->orderByDesc('created_at')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->cursorPaginate($perPage);

        return $records;
    }

    public static function getLastPageNo(string $cacheKey, Language $language, ?int $perPage = null, ?int $cachedTTL = null): int
    {
        $tags = static::cacheTags(false);
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'last-page', [
            'language' => $language->id,
            'per_page' => $perPage ?? static::$perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($lastPage === null) {
            $lastPage = static::dbLastPageNo($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return (int) $lastPage;
    }

    public static function getLastPageNoByFilter(string $cacheKey, Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, ?int $perPage = null, ?int $cachedTTL = null): int
    {
        $request ??= request();
        $tags = static::cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'last-page-by-filter', [
            'filter_model' => $filterModel ? class_basename($filterModel) : null,
            'filter_id' => $filterModel?->id,
            'language' => $language->id,
            'per_page' => $request->input('per_page', $perPage ?? static::$perPage),
            'request' => static::filterRequestFingerprint($request, [
                'news_type_id',
                'category_id',
                'event_id',
                'location_id',
                'tag_id',
                'contributor_id',
            ], $filterModel),
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($lastPage === null) {
            $lastPage = static::dbLastPageNoFilter($language, $request, $filterModel, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return (int) $lastPage;
    }

    public static function getRecords(string $cacheKey, Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, ?int $perPage = null, ?int $cachedTTL = null, bool $isCursorPaginate = false): LengthAwarePaginator | CursorPaginator
    {
        $request ??= request();
        $requestFingerprint = $isCursorPaginate
            ? CacheHelper::requestFingerprint($request)
            : static::filterRequestFingerprint($request, [
                'page',
                'per_page',
                'news_type_id',
                'category_id',
                'event_id',
                'location_id',
                'tag_id',
                'contributor_id',
            ], $filterModel);

        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'records', [
            'cursor_paginate' => $isCursorPaginate,
            'filter_model' => $filterModel ? class_basename($filterModel) : null,
            'filter_id' => $filterModel?->id,
            'language' => $language->id,
            'per_page' => $request->input('per_page', $perPage ?? static::$perPage),
            'request' => $requestFingerprint,
        ]);

        $tags = static::cacheTags();

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = static::dbRecords($language, $request, $filterModel, $perPage, $isCursorPaginate);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public static function getRecordsLimit(string $cacheKey, Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, int $limit = 4, ?int $cachedTTL = null): SupportCollection
    {
        $request ??= request();
        $tags = static::cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'records-limit', [
            'filter_model' => $filterModel ? class_basename($filterModel) : null,
            'filter_id' => $filterModel?->id,
            'language' => $language->id,
            'limit' => $limit,
            'request' => static::filterRequestFingerprint($request, [
                'news_type_id',
                'category_id',
                'event_id',
                'location_id',
                'tag_id',
                'contributor_id',
            ], $filterModel),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = static::dbRecordsLimit($language, $request, $filterModel, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public static function getRecordsLimitAccrodingNewsPlacement(string $cacheKey, Language $language, ?string $pageName = null, ?string $pageSection = null, ?Category $category = null, int $limit = 4, ?int $cachedTTL = null): SupportCollection
    {
        $tags = static::cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'records-by-placement', [
            'category' => $category?->id,
            'language' => $language->id,
            'limit' => $limit,
            'page' => $pageName,
            'page_section' => $pageSection,
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = static::dbRecordsLimitAccrodingNewsPlacement($language, $pageName, $pageSection, $category, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public static function getLatestRecord(string $cacheKey, Language $language, ?int $limit = null, bool $isCursorPaginate = false, ?int $cachedTTL = null): SupportCollection | CursorPaginator
    {
        $tags = static::cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'latest', [
            'cursor_paginate' => $isCursorPaginate,
            'language' => $language->id,
            'limit' => $limit ?? static::$limit,
            'request' => $isCursorPaginate ? CacheHelper::requestFingerprint(request()) : null,
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = static::dbLatest($language, $limit, $isCursorPaginate);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public static function getPopulerRecord(string $cacheKey, Language $language, ?int $limit = null, ?int $cachedTTL = null): SupportCollection
    {
        $tags = CacheHelper::tags(array_merge(static::cacheTags(), [CacheHelper::TAG_NEWS_POPULAR]));
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'popular', [
            'language' => $language->id,
            'limit' => $limit ?? static::$limit,
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = static::dbPopuler($language, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public static function getRecordBySlug(string $cacheKey, Language $language, string $slug, ?int $cachedTTL = null): News
    {
        $tags = static::cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'record-by-slug', [
            'language' => $language->id,
            'slug' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($language, $slug,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return $record;
    }

    public static function getRecordById(string $cacheKey, Language $language, string $id, ?int $cachedTTL = null): News
    {
        $tags = static::cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'record-by-id', [
            'id' => $id,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($language, $id,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return $record;
    }

    public static function getBreakingNews(string $cacheKey, Language $language, ?Request $request = null, int $limit = 10, ?int $cachedTTL = null): CursorPaginator
    {
        $request ??= request();
        $tags = static::cacheTags(true, [CacheHelper::MODEL_BREAKING_NEWS]);
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'breaking-news', [
            'language' => $language->id,
            'per_page' => $limit,
            'request' => CacheHelper::requestFingerprint($request, only: ['cursor']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = static::dbBreakingNews($language, $request, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public static function cachedLatestNews(string $cacheKey, bool $isCursorPaginate = false, ?int $cachedTTL = null): void
    {
        $resource = $cacheKey;
        $languages = Language::orderBy("id", "desc")->get();
        foreach ($languages as $language) {
            $tags = static::cacheTags();
            $cacheKey = CacheHelper::key($resource, CacheHelper::MODEL_NEWS, 'latest', [
                'cursor_paginate' => $isCursorPaginate,
                'language' => $language->id,
                'limit' => static::$limit,
                'request' => $isCursorPaginate ? CacheHelper::requestFingerprint(request()) : null,
            ]);

            $records = static::dbLatest($language, null, $isCursorPaginate);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                $tags
            );
        }
    }

    public static function clearLatestNews(string $cacheKey, bool $isCursorPaginate = false): void
    {
        $resource = $cacheKey;
        $languages = Language::orderBy("id", "desc")->get();
        foreach ($languages as $language) {
            $tags = static::cacheTags();
            $cacheKey = CacheHelper::key($resource, CacheHelper::MODEL_NEWS, 'latest', [
                'cursor_paginate' => $isCursorPaginate,
                'language' => $language->id,
                'limit' => static::$limit,
                'request' => $isCursorPaginate ? CacheHelper::requestFingerprint(request()) : null,
            ]);
            CacheServerHelper::clearCached($cacheKey, $tags);
        }
    }

}
