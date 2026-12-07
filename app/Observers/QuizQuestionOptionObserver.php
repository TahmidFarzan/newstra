<?php
namespace App\Observers;

use App\Models\QuizQuestionOption;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;

class QuizQuestionOptionObserver
{

    public function saved(QuizQuestionOption $quizquestionoption): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_QUESTION_OPTION]));
    }

    public function deleted(QuizQuestionOption $quizquestionoption): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_QUESTION_OPTION]));
    }
}
