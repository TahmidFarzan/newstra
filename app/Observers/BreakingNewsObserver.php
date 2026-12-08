<?php
namespace App\Observers;

use App\Models\BreakingNews;
use App\Services\Cache\NewsCacheService;
use App\Jobs\DeleteBreakingNewsRelationsJob;

class BreakingNewsObserver
{
    public function saved(BreakingNews $breakingNews): void
    {
        NewsCacheService::clearBreakingNewsCached();
    }

    public function deleted(BreakingNews $breakingNews): void
    {
        NewsCacheService::clearBreakingNewsCached();
    }

    public function deleting(BreakingNews $breakingNews): void
    {
        DeleteBreakingNewsRelationsJob::dispatchSync($breakingNews->id);
    }
}
