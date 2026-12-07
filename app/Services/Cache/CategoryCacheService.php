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
    private int $perPage   = 5000;
    private int $cachedTTL = 86400;

    public function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_CATEGORY]));
    }

    private function getPerPage(int | null $perPage = null): int
    {
        return $perPage ?? $this->perPage;
    }

    private function generalQueryRecords(Language $language): Builder
    {
        $records = Category::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->orderBy('id', 'asc');
        }
        return $records;
    }

    private function dbLastPageNo(Language $language, int | null $perPage = null): int
    {
        return (int) ceil($this->generalQueryRecords($language)->count() / $this->getPerPage($perPage));
    }

    private function dbRecords(Request $request, Language $language, int | null $perPage = null): LengthAwarePaginator
    {
        $records = Category::query()->with('language');
        if ($language && $language?->id) {
            $records = $records->where("language_id", $language?->id);
        }

        $records = $records->paginate($this->getPerPage($request->input("per_page", $perPage)));

        return $records;
    }

    private function dbRecordByIdOrSlug(Language $language, string | int $idOrSlug): Category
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

    private function dbRecordSlugTree(Language $language, string $slugTree): Category
    {
        $record = Category::with(['language', 'parent', "children"]);

        if ($language && $language?->id) {
            $record = $record->where("language_id", $language?->id);
        }

        $record = $record->where('slug_tree', $slugTree)
            ->firstOrFail();
        return $record;
    }

    public function getLastPageNo(string $key, Language $language, int | null $perPage = null, int | null $cachedTTL = null): int
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_CATEGORY, 'last-page', [
            'language' => $language->id,
            'per_page' => $perPage ?? $this->perPage,
        ]);

        $lastPage = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
        );

        if ($lastPage === null) {
            $lastPage = $this->dbLastPageNo($language, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $lastPage,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return (int) $lastPage;
    }

    public function getRecords(string $key, Request $request, Language $language, int | null $cachedTTL = null): LengthAwarePaginator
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
            $records = $this->dbRecords($request, $language);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public function getRecordBySlugTree(string $key, Language $language, string $slugTree, int | null $cachedTTL = null): Category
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
            $record = $this->dbRecordSlugTree($language, $slugTree);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public function getRecordById(string $key, Language $language, int | string $id, int | null $cachedTTL = null): Category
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
            $record = $this->dbRecordByIdOrSlug($language, $id);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }

    public function getRecordBySlug(string $key, Language $language, int | string $slug,  int | null $cachedTTL = null): Category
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
            $record = $this->dbRecordByIdOrSlug($language, $slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? $this->cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_CATEGORY, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $record;
    }
}
