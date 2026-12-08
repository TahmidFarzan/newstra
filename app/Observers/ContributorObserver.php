<?php
namespace App\Observers;

use App\Models\Contributor;
use App\Services\Cache\ContributorCacheService;
use App\Jobs\DeleteContributorRelationsJob;

class ContributorObserver
{

    public function saved(Contributor $contributor): void
    {
        ContributorCacheService::clearCached();
    }

    public function deleted(Contributor $contributor): void
    {
        ContributorCacheService::clearCached();
    }

    public function deleting(Contributor $contributor): void
    {
        DeleteContributorRelationsJob::dispatchSync($contributor->id);
    }
}
