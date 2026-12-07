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
    private int $perPage   = 5000;
    private int $cachedTTL = 86400;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE]));
    }

    private function getPerPage(int | null $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function generalQueryRecords(): Builder
    {
        return NewsType::query()->orderBy('id', 'asc');
    }

    private function dbLastPageNo(int | null $perPage = null): int
    {
        return (int) ceil($this->generalQueryRecords()->count() / $this->getPerPage($perPage));
    }

    private function dbRecords(Request $request, int | null $perPage = null): LengthAwarePaginator
    {
        return NewsType::query()->orderBy('id', 'asc')->paginate($this->getPerPage($request->input("per_page", $perPage)));;
    }

    private function dbRecordByIdOrSlug(string | int $idOrSlug): NewsType
    {
        return NewsType::where('id', $idOrSlug)->orWhere('slug', $idOrSlug)->firstOrFail();
    }

    public function getLastPageNo(string $key, int | null $perPage = null, int | null $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_NEWS_TYPE, 'last-page', [
            'per_page' => $perPage ?? $this->perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo($perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
            );
        }

        return (int) $lastPage;
    }

    public function getRecords(string $key, Request $request, int | null $cachedTTL = null): LengthAwarePaginator
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_NEWS_TYPE, 'records', [
            'request' => CacheHelper::requestFingerprint($request, only: ['page', 'per_page']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
        );

        if ($records === null) {
            $records = $this->dbRecords($request);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
            );
        }

        return $records;
    }

    public function getRecordById(string $key, int | string $id, int | null $cachedTTL = null): NewsType
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_NEWS_TYPE, 'record-by-id', [
            'identity' => (string) $id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug($id);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
            );
        }

        return $record;
    }

    public function getRecordBySlug(string $key, string $slug, int | null $cachedTTL = null): NewsType
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_NEWS_TYPE, 'record-by-slug', [
            'identity' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
        );

        if (! $record) {
            $record = $this->dbRecordByIdOrSlug($slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_NEWS_TYPE])
            );
        }

        return $record;
    }
}
