<?php
namespace App\Observers;

use App\Models\Contributor;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteContributorRelationsJob;

class ContributorObserver
{

    public function saved(Contributor $contributor): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_CONTRIBUTOR]));
    }

    public function deleted(Contributor $contributor): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_CONTRIBUTOR]));
    }

    public function deleting(Contributor $contributor): void
    {
        DeleteContributorRelationsJob::dispatchSync($contributor->id);
    }
}
