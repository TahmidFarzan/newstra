<?php
namespace App\Observers;

use App\Models\QuizResult;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;

class QuizResultObserver
{

    public function saved(QuizResult $quizresult): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_RESULT]));
    }

    public function deleted(QuizResult $quizresult): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_RESULT]));
    }
}
