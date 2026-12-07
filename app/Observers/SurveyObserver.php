<?php
namespace App\Observers;

use App\Models\Survey;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteSurveyRelationsJob;

class SurveyObserver
{

    public function saved(Survey $survey): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY]));
    }

    public function deleted(Survey $survey): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY]));
    }

    public function deleting(Survey $survey): void
    {
        DeleteSurveyRelationsJob::dispatchSync($survey->id);
    }
}
