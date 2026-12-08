<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\NewsType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsTypeCacheService
{
    private static int $perPage   = 5000;
    private static int $cachedTTL = 86400;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE]));
    }

    private static function getPerPage(int | null $perPage = null): int
    {
        return $perPage ?? static::$perPage;
    }

    private static function generalQueryRecords(): Builder
    {
        return NewsType::query()->orderBy('id', 'asc');
    }

    private static function dbLastPageNo(int | null $perPage = null): int
    {
        return (int) ceil(static::generalQueryRecords()->count() / static::getPerPage($perPage));
    }

    private static function dbRecords(Request $request, int | null $perPage = null): LengthAwarePaginator
    {
        return NewsType::query()->orderBy('id', 'asc')->paginate(static::getPerPage($request->input("per_page", $perPage)));;
    }

    private static function dbRecordByIdOrSlug(string | int $idOrSlug): NewsType
    {
        return NewsType::where('id', $idOrSlug)->orWhere('slug', $idOrSlug)->firstOrFail();
    }

    public static function getLastPageNo(string $key, int | null $perPage = null, int | null $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_NEWS_TYPE, 'last-page', [
            'per_page' => $perPage ?? static::$perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
        );

        if ($lastPage === null) {
            $lastPage = static::dbLastPageNo($perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
            );
        }

        return (int) $lastPage;
    }

    public static function getRecords(string $key, Request $request, int | null $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_NEWS_TYPE, 'records', [
            'request' => CacheHelper::requestFingerprint($request, only: ['page', 'per_page']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
        );

        if ($records === null) {
            $records = static::dbRecords($request);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
            );
        }

        return $records;
    }

    public static function getRecordById(string $key, int | string $id, int | null $cachedTTL = null): NewsType
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_NEWS_TYPE, 'record-by-id', [
            'identity' => (string) $id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($id);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
            );
        }

        return $record;
    }

    public static function getRecordBySlug(string $key, string $slug, int | null $cachedTTL = null): NewsType
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_NEWS_TYPE, 'record-by-slug', [
            'identity' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
            );
        }

        return $record;
    }
}
