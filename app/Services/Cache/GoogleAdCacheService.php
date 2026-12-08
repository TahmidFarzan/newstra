<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\GoogleAd;
use Illuminate\Support\Collection;

class GoogleAdCacheService
{
    private static int $cachedTTL = 86400;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_GOOGLE_AD]));
    }

    private static function dbGoogleAdsByTypeAndPlacement(string $page, string $type, string|int|null $placement): Collection
    {
        $googleAds = GoogleAd::where('page', $page)->where('type', $type);
        if ($placement) {
            $googleAds = $googleAds->where('placement', $placement);
        }
        $googleAds = $googleAds->orderBy('id', 'desc')->get();
        return $googleAds;
    }

    public static function getGoogleAdsByTypeAndPlacement(string $key, string $page, string $type, string|int|null $placement, ?int $cachedTTL = null): Collection
    {
        $parameters = [
            'page' => $page,
            'type' => $type,
        ];

        if ($placement) {
            $parameters['placement'] = $placement;
        }

        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_GOOGLE_AD, 'by-page-type-and-placement', $parameters);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_GOOGLE_AD])
        );

        if (! $records) {
            $records = static::dbGoogleAdsByTypeAndPlacement($page, $type, $placement);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_GOOGLE_AD])
            );
        }

        return $records;
    }
}
