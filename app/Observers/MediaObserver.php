<?php
namespace App\Observers;

use App\Events\MediaUpdatedEvent;
use App\Services\Cache\MediaCacheService;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaObserver
{

    public function saved(Media $media): void
    {
        MediaCacheService::clearCached();
    }

    public function deleted(Media $media): void
    {
        MediaCacheService::clearCached();
    }

    public function updating(Media $media): void
    {
        $dirty = $media->getDirty();

        if (! empty($dirty)) {
            event(new MediaUpdatedEvent($media, $dirty));
        }
    }
}
