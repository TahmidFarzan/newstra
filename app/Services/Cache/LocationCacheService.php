<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Category;
use App\Models\Language;
use App\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class LocationCacheService
{
    private int $perPage = 5000;

    private int $cachedTTL = 86400;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_LOCATION]));
    }

    private function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function generalQueryRecords(Language $language): Builder
    {
        $records = Location::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->orderBy('id', 'asc');
        }

        return $records;
    }

    private function dbRecordMaxDepthAndLevel(Language $language, ?Category $category,): object
    {

        $maxDepth = 0;
        if (DB::connection()->getDriverName() === 'sqlite') {

            $bindings = [
                $category?->id,
                $language->id,
                $category?->id,
                $language->id,
            ];

            $row = DB::selectOne(
                <<<SQL
            WITH RECURSIVE location_tree AS (
                SELECT
                    id,
                    parent_id,
                    0 AS depth
                FROM locations
                WHERE parent_id IS NULL
                  AND category_id = ?
                  AND language_id = ?

                UNION ALL

                SELECT
                    l.id,
                    l.parent_id,
                    lt.depth + 1
                FROM locations l
                INNER JOIN location_tree lt
                    ON lt.id = l.parent_id
                WHERE l.category_id = ?
                  AND l.language_id = ?
            )
            SELECT COALESCE(MAX(depth), 0) AS max_depth
            FROM location_tree
            SQL,
                $bindings
            );

            $maxDepth = (int) ($row->max_depth ?? 0);
        } else {

            $maxDepth = Location::withQueryConstraint(
                fn(Builder $query) => $query
                    ->where('locations.category_id', $category?->id)
                    ->where('locations.language_id', $language->id),

                fn() => Location::treeOf(
                    fn(Builder $query) => $query
                        ->whereNull('parent_id')
                )
            )->max('depth') ?? 0;
        }

        $maxDepth = $maxDepth !== null ? (int) $maxDepth : null;

        $data = (object) [
            'max_depth' => $maxDepth ?? 0,
            'max_level' => $maxDepth !== null ? $maxDepth + 1 : 0,
        ];

        return $data;
    }

    private function dbLastPageNo(Language $language, ?int $perPage = null): int
    {
        return (int) ceil($this->generalQueryRecords($language)->count() / $this->getPerPage($perPage));
    }

    private function dbRecords(Request $request, Language $language, ?int $perPage = null): LengthAwarePaginator
    {
        $records = Location::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        $records = $records->paginate($this->getPerPage($request->input('per_page', $perPage)));

        return $records;
    }

    private function dbRecordByIdOrSlug(Language $language, string | int $idOrSlug,): Location
    {
        $record = Location::with(['language', 'parent', 'children']);

        if ($language && $language?->id) {
            $record = $record->where('language_id', $language?->id);
        }

        $record = $record->where('slug', $idOrSlug)
            ->orWhere('id', $idOrSlug)
            ->firstOrFail();

        return $record;
    }

    private function dbRecordSlugTree(Language $language, string $slugTree,): Location
    {
        $record = Location::with(['language', 'parent', 'children']);

        if ($language && $language?->id) {
            $record = $record->where('language_id', $language?->id);
        }

        $record = $record->where('slug_tree', $slugTree)
            ->firstOrFail();

        return $record;
    }

    public function getLastPageNo(string $key, Language $language, ?int $perPage = null, ?int $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LOCATION, 'last-page', [
            'language' => $language->id,
            'per_page' => $perPage ?? $this->perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return (int) $lastPage;
    }

    public function getRecords(string $key, Request $request, Language $language, ?int $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LOCATION, 'records', [
            'language' => $language->id,
            'request' => CacheHelper::requestFingerprint($request, only: ['page', 'per_page']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
        );

        if ($records === null) {
            $records = $this->dbRecords($request, $language);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public function getMaxDepthAndLevel(string $key, Language $language, ?Category $category, ?int $cachedTTL = null): object
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LOCATION, 'max-depth-and-level', [
            'category' => $category?->id,
            'language' => $language->id,
        ]);

        $data = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $data) {
            $data = $this->dbRecordMaxDepthAndLevel($language, $category,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $data,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $data;
    }

    public function getRecordBySlugTree(string $key, Language $language, string $slugTree, ?int $cachedTTL = null): Location
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LOCATION, 'record-by-slug-tree', [
            'language' => $language->id,
            'slug_tree' => $slugTree,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = $this->dbRecordSlugTree($language, $slugTree,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public function getRecordById(string $key, Language $language, int | string $id, ?int $cachedTTL = null): Location
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LOCATION, 'record-by-id', [
            'identity' => (string) $id,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug($language, $id,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public function getRecordBySlug(string $key, Language $language, string $slug, ?int $cachedTTL = null): Location
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LOCATION, 'record-by-slug', [
            'identity' => $slug,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug($language, $slug,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LOCATION, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }
}
