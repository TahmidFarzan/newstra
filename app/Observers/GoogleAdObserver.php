<?php
namespace App\Observers;

use App\Models\GoogleAd;
use App\Services\Cache\GoogleAdCacheService;
use App\Jobs\DeleteGoogleAdRelationsJob;

class GoogleAdObserver
{

    public function saved(GoogleAd $googlead): void
    {
        GoogleAdCacheService::clearCached();
    }

    public function deleted(GoogleAd $googlead): void
    {
        GoogleAdCacheService::clearCached();
    }

    public function deleting(GoogleAd $googlead): void
    {
        DeleteGoogleAdRelationsJob::dispatchSync($googlead->id);
    }
}
