<?php
namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Events\MediaUpdatedEvent;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaObserver
{

    public function saved(Media $media): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MEDIA]));
    }

    public function deleted(Media $media): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_MEDIA]));
    }

    public function updating(Media $media): void
    {
        $dirty = $media->getDirty();

        if (! empty($dirty)) {
            event(new MediaUpdatedEvent($media, $dirty));
        }
    }
}
