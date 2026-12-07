<?php
namespace App\Observers;

use App\Models\Tag;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteTagRelationsJob;

class TagObserver
{

    public function saved(Tag $tag): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_TAG]));
    }

    public function deleted(Tag $tag): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_TAG]));
    }

    public function deleting(Tag $tag): void
    {
        DeleteTagRelationsJob::dispatchSync($tag->id);
    }
}
