<?php
namespace App\Observers;

use App\Models\SurveyQuestionResult;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;

class SurveyQuestionResultObserver
{

    public function saved(SurveyQuestionResult $surveyQuestionResult): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY_QUESTION_RESULT]));
    }

    public function deleted(SurveyQuestionResult $surveyQuestionResult): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY_QUESTION_RESULT]));
    }


}
