<?php
namespace App\Observers;

use App\Models\Event;
use App\Services\Cache\EventCacheService;
use App\Jobs\DeleteEventRelationsJob;

class EventObserver
{

    public function saved(Event $event): void
    {
        EventCacheService::clearCached();
    }

    public function deleted(Event $event): void
    {
        EventCacheService::clearCached();
    }

    public function deleting(Event $event): void
    {
        DeleteEventRelationsJob::dispatchSync($event->id);
    }


}
