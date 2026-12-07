<?php
namespace App\Observers;

use App\Models\SurveyQuestion;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteSurveyQuestionRelationsJob;

class SurveyQuestionObserver
{

    public function saved(SurveyQuestion $surveyQuestion): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY_QUESTION]));
    }

    public function deleted(SurveyQuestion $surveyQuestion): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY_QUESTION]));
    }

    public function deleting(SurveyQuestion $surveyQuestion): void
    {
        DeleteSurveyQuestionRelationsJob::dispatchSync($surveyQuestion->id);
    }
}
