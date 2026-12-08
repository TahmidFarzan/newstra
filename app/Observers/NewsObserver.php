<?php
namespace App\Observers;

use App\Models\News;
use App\Services\Cache\NewsCacheService;
use App\Jobs\DeleteNewsRelationsJob;

class NewsObserver
{

    public function saved(News $news): void
    {
        NewsCacheService::clearCached();
    }

    public function deleted(News $news): void
    {
        NewsCacheService::clearCached();
    }

    public function deleting(News $news): void
    {
        DeleteNewsRelationsJob::dispatchSync($news->id);
    }
}
