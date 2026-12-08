<?php
namespace App\Observers;

use App\Models\Tag;
use App\Services\Cache\TagCacheService;
use App\Jobs\DeleteTagRelationsJob;

class TagObserver
{

    public function saved(Tag $tag): void
    {
        TagCacheService::clearCached();
    }

    public function deleted(Tag $tag): void
    {
        TagCacheService::clearCached();
    }

    public function deleting(Tag $tag): void
    {
        DeleteTagRelationsJob::dispatchSync($tag->id);
    }
}
