<?php
namespace App\Observers;

use App\Models\SurveyQuestion;
use App\Services\Cache\SurveyCacheService;
use App\Jobs\DeleteSurveyQuestionRelationsJob;

class SurveyQuestionObserver
{

    public function saved(SurveyQuestion $surveyQuestion): void
    {
        SurveyCacheService::clearSurveyQuestionCached();
    }

    public function deleted(SurveyQuestion $surveyQuestion): void
    {
        SurveyCacheService::clearSurveyQuestionCached();
    }

    public function deleting(SurveyQuestion $surveyQuestion): void
    {
        DeleteSurveyQuestionRelationsJob::dispatchSync($surveyQuestion->id);
    }
}
