<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Language;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class LanguageCacheService
{
    private static int $perPage   = 5000;
    private static int $cachedTTL = 86400;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_LANGUAGE]));
    }

    private static function getPerPage(int | null $perPage = null): int
    {
        return $perPage ?? static::$perPage;
    }

    private static function dbRecords(Request $request, int | null $perPage = null): LengthAwarePaginator
    {
        return Language::query()->orderBy('id', 'asc')->paginate(static::getPerPage($request->input("per_page", $perPage)));;
    }

    private static function dbRecordByIdOrSlug(string | int $idOrSlug): Language
    {
        return Language::where('id', $idOrSlug)->orWhere('slug', $idOrSlug)->firstOrFail();
    }

    private static function dbRecordByCodeFirst(string $code): Language|null
    {
        return Language::where('code', $code)->first() ?? null;
    }

    private static function dbRecordByDefault(): Language
    {
        return Language::where('is_default', true)->firstOrFail();
    }

    public static function getRecords(string $key, Request $request, int | null $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LANGUAGE, 'records', [
            'request' => CacheHelper::requestFingerprint($request, only: ['page', 'per_page']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
        );

        if ($records === null) {
            $records = static::dbRecords($request);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public static function getRecordById(string $key, int | string $id, int | null $cachedTTL = null): Language
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LANGUAGE, 'record-by-id', [
            'identity' => (string) $id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($id);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public static function getRecordBySlug(string $key, string $slug, int | null $cachedTTL = null): Language
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LANGUAGE, 'record-by-slug', [
            'identity' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordByIdOrSlug($slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public static function getRecordByCodeFirst(string $key, string $code, int | null $cachedTTL = null): Language | null
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LANGUAGE, 'record-by-code', [
            'code' => $code,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordByCodeFirst($code);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public static function getRecordByDefault(string $key, int | null $cachedTTL = null): Language
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_LANGUAGE, 'default-record');

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
        );

        if (! $record) {
            $record = static::dbRecordByDefault();

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }
}
