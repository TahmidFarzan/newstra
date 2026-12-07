<?php
namespace App\Observers;

use App\Models\BreakingNews;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteBreakingNewsRelationsJob;

class BreakingNewsObserver
{
    public function saved(BreakingNews $breakingNews): void
    {
       CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_BREAKING_NEWS]));
    }

    public function deleted(BreakingNews $breakingNews): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_BREAKING_NEWS]));
    }

    public function deleting(BreakingNews $breakingNews): void
    {
        DeleteBreakingNewsRelationsJob::dispatchSync($breakingNews->id);
    }
}
