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
    private int $perPage = 5000;

    private int $limit = 1000;

    private int $cachedTTL = 86400;

    private CategoryCacheService $categoryCacheService;

    private LocationCacheService $locationCacheService;

    public function __construct(CategoryCacheService $categoryCacheService, LocationCacheService $locationCacheService)
    {
        $this->categoryCacheService = $categoryCacheService;
        $this->locationCacheService = $locationCacheService;
    }

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS]));
    }

    private function perPage(?int $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function cacheTags(bool $includeRelationships = true, array $dependencies = []): array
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

    private function filterRequestFingerprint(Request $request, array $parameters, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null): ?string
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

    private function dbRecordsGeneralQuery(Language $language): Builder
    {
        $records = News::where('is_published', true);
        if ($language && $language?->id) {
            $records = $records->where('language_id', $language->id);
        }

        return $records;
    }

    private function dbRecords(Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, ?int $perPage = null, bool $isCursorPaginate = false): LengthAwarePaginator | CursorPaginator
    {
        $request ??= request();
        $sPerPage = $this->perPage($request->input('per_page', $perPage));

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

            $category = $this->categoryCacheService->getRecordById(
                CacheHelper::MODEL_NEWS,
                $language,
                $categoryId,

                $this->cachedTTL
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

            $location = $this->locationCacheService->getRecordById(
                CacheHelper::MODEL_NEWS,
                $language,
                $locationId,
                $this->cachedTTL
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

    private function dbRecordsLimit(Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, int $limit = 4): EloquentCollection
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

            $category = $this->categoryCacheService->getRecordById(
                CacheHelper::MODEL_NEWS,
                $language,
                $categoryId,

                $this->cachedTTL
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

            $location = $this->locationCacheService->getRecordById(
                CacheHelper::MODEL_NEWS,
                $language,
                $locationId,

                $this->cachedTTL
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

    private function dbRecordsLimitAccrodingNewsPlacement(Language $language, ?string $pageName = null, ?string $pageSection = null, ?Category $category = null, int $limit = 4): EloquentCollection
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

    private function dbLatest(Language $language, ?int $limit = null, bool $isCursorPaginate = false): EloquentCollection | CursorPaginator
    {
        $limit = $limit ?? $this->limit;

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

    private function dbPopuler(Language $language, ?int $limit = null,): EloquentCollection
    {
        $limit = $limit ?? $this->limit;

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

    private function dbLastPageNo(Language $language, ?int $perPage = null): int
    {
        $perPage = $this->perPage($perPage);

        return (int) ceil($this->dbRecordsGeneralQuery($language)->count() / $perPage);
    }

    private function dbLastPageNoFilter(Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, ?int $perPage = null): int
    {

        $request ??= request();
        $perPage = $this->perPage($request->input('per_page', $perPage));

        $records = $this->dbRecordsGeneralQuery($language);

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

            $category = $this->categoryCacheService->getRecordById(
                CacheHelper::MODEL_NEWS,
                $categoryId,
                $language,
                $this->cachedTTL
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

            $location = $this->locationCacheService->getRecordById(
                CacheHelper::MODEL_NEWS,
                $locationId,
                $language,
                $this->cachedTTL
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

    private function dbRecordByIdOrSlug(Language $language, string | int $idOrSlug,): News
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

    private function dbBreakingNews(Language $language, ?Request $request = null, int $perPage = 10): CursorPaginator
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

    public function getLastPageNo(string $cacheKey, Language $language, ?int $perPage = null, ?int $cachedTTL = null): int
    {
        $tags = $this->cacheTags(false);
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'last-page', [
            'language' => $language->id,
            'per_page' => $perPage ?? $this->perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return (int) $lastPage;
    }

    public function getLastPageNoByFilter(string $cacheKey, Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, ?int $perPage = null, ?int $cachedTTL = null): int
    {
        $request ??= request();
        $tags = $this->cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'last-page-by-filter', [
            'filter_model' => $filterModel ? class_basename($filterModel) : null,
            'filter_id' => $filterModel?->id,
            'language' => $language->id,
            'per_page' => $request->input('per_page', $perPage ?? $this->perPage),
            'request' => $this->filterRequestFingerprint($request, [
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
            $lastPage = $this->dbLastPageNoFilter($language, $request, $filterModel, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return (int) $lastPage;
    }

    public function getRecords(string $cacheKey, Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, ?int $perPage = null, ?int $cachedTTL = null, bool $isCursorPaginate = false): LengthAwarePaginator | CursorPaginator
    {
        $request ??= request();
        $requestFingerprint = $isCursorPaginate
            ? CacheHelper::requestFingerprint($request)
            : $this->filterRequestFingerprint($request, [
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
            'per_page' => $request->input('per_page', $perPage ?? $this->perPage),
            'request' => $requestFingerprint,
        ]);

        $tags = $this->cacheTags();

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = $this->dbRecords($language, $request, $filterModel, $perPage, $isCursorPaginate);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public function getRecordsLimit(string $cacheKey, Language $language, ?Request $request = null, NewsType | Category | Tag | Contributor | Event | Location | null $filterModel = null, int $limit = 4, ?int $cachedTTL = null): SupportCollection
    {
        $request ??= request();
        $tags = $this->cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'records-limit', [
            'filter_model' => $filterModel ? class_basename($filterModel) : null,
            'filter_id' => $filterModel?->id,
            'language' => $language->id,
            'limit' => $limit,
            'request' => $this->filterRequestFingerprint($request, [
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
            $records = $this->dbRecordsLimit($language, $request, $filterModel, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public function getRecordsLimitAccrodingNewsPlacement(string $cacheKey, Language $language, ?string $pageName = null, ?string $pageSection = null, ?Category $category = null, int $limit = 4, ?int $cachedTTL = null): SupportCollection
    {
        $tags = $this->cacheTags();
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
            $records = $this->dbRecordsLimitAccrodingNewsPlacement($language, $pageName, $pageSection, $category, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public function getLatestRecord(string $cacheKey, Language $language, ?int $limit = null, bool $isCursorPaginate = false, ?int $cachedTTL = null): SupportCollection | CursorPaginator
    {
        $tags = $this->cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'latest', [
            'cursor_paginate' => $isCursorPaginate,
            'language' => $language->id,
            'limit' => $limit ?? $this->limit,
            'request' => $isCursorPaginate ? CacheHelper::requestFingerprint(request()) : null,
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = $this->dbLatest($language, $limit, $isCursorPaginate);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public function getPopulerRecord(string $cacheKey, Language $language, ?int $limit = null, ?int $cachedTTL = null): SupportCollection
    {
        $tags = CacheHelper::tags(array_merge($this->cacheTags(), [CacheHelper::TAG_NEWS_POPULAR]));
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'popular', [
            'language' => $language->id,
            'limit' => $limit ?? $this->limit,
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if ($records === null) {
            $records = $this->dbPopuler($language, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public function getRecordBySlug(string $cacheKey, Language $language, string $slug, ?int $cachedTTL = null): News
    {
        $tags = $this->cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'record-by-slug', [
            'language' => $language->id,
            'slug' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug($language, $slug,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return $record;
    }

    public function getRecordById(string $cacheKey, Language $language, string $id, ?int $cachedTTL = null): News
    {
        $tags = $this->cacheTags();
        $cacheKey = CacheHelper::key($cacheKey, CacheHelper::MODEL_NEWS, 'record-by-id', [
            'id' => $id,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            $tags
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug($language, $id,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return $record;
    }

    public function getBreakingNews(string $cacheKey, Language $language, ?Request $request = null, int $limit = 10, ?int $cachedTTL = null): CursorPaginator
    {
        $request ??= request();
        $tags = $this->cacheTags(true, [CacheHelper::MODEL_BREAKING_NEWS]);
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
            $records = $this->dbBreakingNews($language, $request, $limit);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }

        return $records;
    }

    public function cachedLatestNews(string $cacheKey, bool $isCursorPaginate = false, ?int $cachedTTL = null): void
    {
        $resource = $cacheKey;
        $languages = Language::orderBy("id", "desc")->get();
        foreach ($languages as $language) {
            $tags = $this->cacheTags();
            $cacheKey = CacheHelper::key($resource, CacheHelper::MODEL_NEWS, 'latest', [
                'cursor_paginate' => $isCursorPaginate,
                'language' => $language->id,
                'limit' => $this->limit,
                'request' => $isCursorPaginate ? CacheHelper::requestFingerprint(request()) : null,
            ]);

            $records = $this->dbLatest($language, null, $isCursorPaginate);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                $tags
            );
        }
    }

    public function clearLatestNews(string $cacheKey, bool $isCursorPaginate = false): void
    {
        $resource = $cacheKey;
        $languages = Language::orderBy("id", "desc")->get();
        foreach ($languages as $language) {
            $tags = $this->cacheTags();
            $cacheKey = CacheHelper::key($resource, CacheHelper::MODEL_NEWS, 'latest', [
                'cursor_paginate' => $isCursorPaginate,
                'language' => $language->id,
                'limit' => $this->limit,
                'request' => $isCursorPaginate ? CacheHelper::requestFingerprint(request()) : null,
            ]);
            CacheServerHelper::clearCached($cacheKey, $tags);
        }
    }

}
