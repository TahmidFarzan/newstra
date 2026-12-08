<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Helpers\EventHelper;
use App\Models\Event;
use App\Models\Language;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EventCacheService
{
    private static int $perPage = 5000;

    private static int $cachedTTL = 86400;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_EVENT]));
    }

    private static function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? static::$perPage;
    }

    private static function generalQueryRecords(Language $language): Builder
    {
        $records = Event::query()->with('language');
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
        $records = Event::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        $records = $records->paginate(static::getPerPage($request->input('per_page', $perPage)));

        return $records;
    }

    private static function dbRecordsByPosition(Language $language, string $position = EventHelper::POSITION_TOP, ): Collection
    {
        return Event::with(['desktopBannerImage', 'mobileBannerImage'])->where('language_id', $language->id)
            ->where('position', $position)
            ->where('is_active', true)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->whereDate('start_date', '<=', now()->toDateString())
            ->whereDate('end_date', '>=', now()->toDateString())
            ->get();
    }

    private static function dbRecordByIdOrSlug(Language $language,string|int $idOrSlug, ): Event
    {
        $record = Event::with(['language', 'desktopBannerImage', 'mobileBannerImage'])->where('is_active', true);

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
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_EVENT, 'last-page', [
            'language' => $language->id,
            'per_page' => $perPage ?? static::$perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE])
        );

        if ($lastPage === null) {
            $lastPage = static::dbLastPageNo($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return (int) $lastPage;
    }

    public static function getRecords(string $key, Request $request, Language $language, ?int $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_EVENT, 'records', [
            'language' => $language->id,
            'request' => CacheHelper::requestFingerprint($request, only: ['page', 'per_page']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE])
        );

        if ($records === null) {
            $records = static::dbRecords($request, $language);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public static function getRecordsByPosition(string $key, Language $language,string $position = EventHelper::POSITION_TOP,  ?int $cachedTTL = null): Collection
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_EVENT, 'records-by-position', [
            'language' => $language->id,
            'position' => $position,
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE])
        );

        if ($records === null) {
            $records = static::dbRecordsByPosition($language, $position);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public static function getRecordById(string $key, int|string $id, Language $language, ?int $cachedTTL = null): Event
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_EVENT, 'record-by-id', [
            'identity' => (string) $id,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MEDIA])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($language, $id, );

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MEDIA])
            );
        }

        return $record;
    }

    public static function getRecordBySlug(string $key, Language $language, string $slug,  ?int $cachedTTL = null): Event
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_EVENT, 'record-by-slug', [
            'identity' => $slug,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MEDIA])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($language, $slug, );

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_EVENT, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_MEDIA])
            );
        }

        return $record;
    }
}
