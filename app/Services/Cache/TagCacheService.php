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
    private int $perPage = 5000;

    private int $cachedTTL = 86400;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_TAG]));
    }

    private function getPerPage(?int $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function generalQueryRecords(Language $language): Builder
    {
        $records = Tag::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->orderBy('id', 'asc');
        }

        return $records;
    }

    private function dbLastPageNo(Language $language, ?int $perPage = null): int
    {
        return (int) ceil($this->generalQueryRecords($language)->count() / $this->getPerPage($perPage));
    }

    private function dbRecords(Request $request, Language $language, ?int $perPage = null): LengthAwarePaginator
    {
        $records = Tag::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        $records = $records->paginate($this->getPerPage($request->input('per_page', $perPage)));

        return $records;
    }

    private function dbRecordsLimitForTrend(Language $language, ?int $perPage = null): Collection
    {
        return Trend::with([
            'tag',
        ])
            ->where('is_current', true)
            ->whereRelation('tag', 'language_id', $language->id)
            ->orderBy('position', 'asc')
            ->orderBy('id', 'desc')
            ->limit($this->getPerPage($perPage))
            ->get();
    }

    private function dbRecordByIdOrSlug(Language $language, string|int $idOrSlug, ): Tag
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

    public function getLastPageNo(string $key, Language $language, ?int $perPage = null, ?int $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_TAG, 'last-page', [
            'language' => $language->id,
            'per_page' => $perPage ?? $this->perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return (int) $lastPage;
    }

    public function getRecords(string $key, Language $language, Request $request,  ?int $cachedTTL = null): LengthAwarePaginator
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
            $records = $this->dbRecords( $request, $language, );

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public function getRecordsLimitForTrend(string $key, Language $language, ?int $perPage = null, ?int $cachedTTL = null): Collection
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
            $records = $this->dbRecordsLimitForTrend($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_TREND])
            );
        }

        return $records;
    }

    public function getRecordById(string $key, Language $language, int|string $id,  ?int $cachedTTL = null): Tag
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
            $record = $this->dbRecordByIdOrSlug($language, $id);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public function getRecordBySlug(string $key, Language $language, string $slug,?int $cachedTTL = null): Tag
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
            $record = $this->dbRecordByIdOrSlug( $language, $slug,);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_TAG, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }
}
