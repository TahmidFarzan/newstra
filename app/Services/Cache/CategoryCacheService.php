<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Category;
use App\Models\Language;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryCacheService
{
    private static int $perPage   = 5000;
    private static int $cachedTTL = 86400;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_CATEGORY]));
    }

    private static function getPerPage(int | null $perPage = null): int
    {
        return $perPage ?? static::$perPage;
    }

    private static function generalQueryRecords(Language $language): Builder
    {
        $records = Category::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->orderBy('id', 'asc');
        }
        return $records;
    }

    private static function dbLastPageNo(Language $language, int | null $perPage = null): int
    {
        return (int) ceil(static::generalQueryRecords($language)->count() / static::getPerPage($perPage));
    }

    private static function dbRecords(Request $request, Language $language, int | null $perPage = null): LengthAwarePaginator
    {
        $records = Category::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->where("language_id", $language?->id);
        }

        $records = $records->paginate(static::getPerPage($request->input("per_page", $perPage)));

        return $records;
    }

    private static function dbRecordByIdOrSlug(Language $language, string | int $idOrSlug): Category
    {
        $record = Category::with(['language', 'parent', "children"]);

        if ($language && $language?->id) {
            $record = $record->where("language_id", $language?->id);
        }

        $record = $record->where('slug', $idOrSlug)
            ->orWhere('id', $idOrSlug)
            ->firstOrFail();
        return $record;
    }

    private static function dbRecordSlugTree(Language $language, string $slugTree): Category
    {
        $record = Category::with(['language', 'parent', "children"]);

        if ($language && $language?->id) {
            $record = $record->where("language_id", $language?->id);
        }

        $record = $record->where('slug_tree', $slugTree)
            ->firstOrFail();
        return $record;
    }

    public static function getLastPageNo(string $key, Language $language, int | null $perPage = null, int | null $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_CATEGORY, 'last-page', [
            'language' => $language->id,
            'per_page' => $perPage ?? static::$perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
        );

        if ($lastPage === null) {
            $lastPage = static::dbLastPageNo($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return (int) $lastPage;
    }

    public static function getRecords(string $key, Request $request, Language $language, int | null $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_CATEGORY, 'records', [
            'language' => $language->id,
            'request' => CacheHelper::requestFingerprint($request, only: ['page', 'per_page']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
        );

        if ($records === null) {
            $records = static::dbRecords($request, $language);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public static function getRecordBySlugTree(string $key, Language $language, string $slugTree, int | null $cachedTTL = null): Category
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_CATEGORY, 'record-by-slug-tree', [
            'language' => $language->id,
            'slug_tree' => $slugTree,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordSlugTree($language, $slugTree);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public static function getRecordById(string $key, Language $language, int | string $id, int | null $cachedTTL = null): Category
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_CATEGORY, 'record-by-id', [
            'identity' => (string) $id,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($language, $id);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public static function getRecordBySlug(string $key, Language $language, int | string $slug,  int | null $cachedTTL = null): Category
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_CATEGORY, 'record-by-slug', [
            'identity' => $slug,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($language, $slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }
}
