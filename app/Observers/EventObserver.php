<?php
namespace App\Observers;

use App\Models\Event;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteEventRelationsJob;

class EventObserver
{

    public function saved(Event $event): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_EVENT]));
    }

    public function deleted(Event $event): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_EVENT]));
    }

    public function deleting(Event $event): void
    {
        DeleteEventRelationsJob::dispatchSync($event->id);
    }


}
