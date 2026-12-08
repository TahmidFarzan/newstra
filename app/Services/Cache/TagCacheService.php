<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Language;
use App\Models\Tag;
use App\Models\Trend;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TagCacheService
{
    private static int $perPage = 5000;

    private static int $cachedTTL = 86400;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_TAG]));
    }

    public static function clearTrendCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_TREND]));
    }

    private static function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? static::$perPage;
    }

    private static function generalQueryRecords(Language $language): Builder
    {
        $records = Tag::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->orderBy('id', 'asc');
        }

        return $records;
    }

    private static function dbLastPageNo(Language $language, ?int $perPage = null): int
    {
        return (int) ceil(static::generalQueryRecords($language)->count() / static::getPerPage($perPage));
    }

    private static function dbRecords(Request $request, Language $language, ?int $perPage = null): LengthAwarePaginator
    {
        $records = Tag::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        $records = $records->paginate(static::getPerPage($request->input('per_page', $perPage)));

        return $records;
    }

    private static function dbRecordsLimitForTrend(Language $language, ?int $perPage = null): Collection
    {
        return Trend::with([
            'tag',
        ])
            ->where('is_current', true)
            ->whereRelation('tag', 'language_id', $language->id)
            ->orderBy('position', 'asc')
            ->orderBy('id', 'desc')
            ->limit(static::getPerPage($perPage))
            ->get();
    }

    private static function dbRecordByIdOrSlug(Language $language, string|int $idOrSlug, ): Tag
    {
        $record = Tag::with(['language']);

        if ($language && $language?->id) {
            $record = $record->where('language_id', $language?->id);
        }

        $record = $record->where('slug', $idOrSlug)
            ->orWhere('id', $idOrSlug)
            ->firstOrFail();

        return $record;
    }

    public static function getLastPageNo(string $key, Language $language, ?int $perPage = null, ?int $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_TAG, 'last-page', [
            'language' => $language->id,
            'per_page' => $perPage ?? static::$perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
        );

        if ($lastPage === null) {
            $lastPage = static::dbLastPageNo($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return (int) $lastPage;
    }

    public static function getRecords(string $key, Language $language, Request $request,  ?int $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_TAG, 'records', [
            'language' => $language->id,
            'request' => CacheHelper::requestFingerprint($request, only: ['page', 'per_page']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
        );

        if ($records === null) {
            $records = static::dbRecords( $request, $language, );

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public static function getRecordsLimitForTrend(string $key, Language $language, ?int $perPage = null, ?int $cachedTTL = null): Collection
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_TAG, 'records-for-trend', [
            'language' => $language->id,
            'per_page' => $perPage,
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_TREND])
        );

        if ($records === null) {
            $records = static::dbRecordsLimitForTrend($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_TREND])
            );
        }

        return $records;
    }

    public static function getRecordById(string $key, Language $language, int|string $id,  ?int $cachedTTL = null): Tag
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_TAG, 'record-by-id', [
            'identity' => (string) $id,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($language, $id);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public static function getRecordBySlug(string $key, Language $language, string $slug,?int $cachedTTL = null): Tag
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_TAG, 'record-by-slug', [
            'identity' => $slug,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug( $language, $slug,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }
}
