<?php
namespace App\Observers;

use App\Models\QuizQuestion;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;

class QuizQuestionObserver
{

    public function saved(QuizQuestion $quizquestion): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_QUESTION]));
    }

    public function deleted(QuizQuestion $quizquestion): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_QUESTION]));
    }
}
