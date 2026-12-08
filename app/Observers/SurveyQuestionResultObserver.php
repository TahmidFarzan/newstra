<?php
namespace App\Observers;

use App\Models\SurveyQuestionResult;
use App\Services\Cache\SurveyCacheService;

class SurveyQuestionResultObserver
{

    public function saved(SurveyQuestionResult $surveyQuestionResult): void
    {
        SurveyCacheService::clearSurveyQuestionResultCached();
    }

    public function deleted(SurveyQuestionResult $surveyQuestionResult): void
    {
        SurveyCacheService::clearSurveyQuestionResultCached();
    }


}
