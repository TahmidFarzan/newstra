<?php

namespace App\Observers;

use App\Models\Language;
use App\Services\Cache\LanguageCacheService;

class LanguageObserver
{
    public function saved(Language $language): void
    {
        LanguageCacheService::clearCached();
    }

    public function deleted(Language $language): void
    {
        LanguageCacheService::clearCached();
    }
}
