<?php
namespace App\Observers;

use App\Models\GoogleAd;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteGoogleAdRelationsJob;

class GoogleAdObserver
{

    public function saved(GoogleAd $googlead): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_GOOGLE_AD]));
    }

    public function deleted(GoogleAd $googlead): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_GOOGLE_AD]));
    }

    public function deleting(GoogleAd $googlead): void
    {
        DeleteGoogleAdRelationsJob::dispatchSync($googlead->id);
    }
}
