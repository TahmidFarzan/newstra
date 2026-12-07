<?php

namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Language;

class LanguageObserver
{
    public function saved(Language $language): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_LANGUAGE]));
    }

    public function deleted(Language $language): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_LANGUAGE]));
    }
}
