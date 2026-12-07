<?php
namespace App\Observers;

use App\Models\News;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteNewsRelationsJob;

class NewsObserver
{

    public function saved(News $news): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS]));
    }

    public function deleted(News $news): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_NEWS]));
    }

    public function deleting(News $news): void
    {
        DeleteNewsRelationsJob::dispatchSync($news->id);
    }
}
