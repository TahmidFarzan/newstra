<?php
namespace App\Observers;

use App\Models\Survey;
use App\Services\Cache\SurveyCacheService;
use App\Jobs\DeleteSurveyRelationsJob;

class SurveyObserver
{

    public function saved(Survey $survey): void
    {
        SurveyCacheService::clearCached();
    }

    public function deleted(Survey $survey): void
    {
        SurveyCacheService::clearCached();
    }

    public function deleting(Survey $survey): void
    {
        DeleteSurveyRelationsJob::dispatchSync($survey->id);
    }
}
