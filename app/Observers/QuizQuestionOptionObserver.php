<?php
namespace App\Observers;

use App\Models\QuizQuestionOption;
use App\Services\Cache\QuizCacheService;

class QuizQuestionOptionObserver
{

    public function saved(QuizQuestionOption $quizquestionoption): void
    {
        QuizCacheService::clearQuizQuestionOptionCached();
    }

    public function deleted(QuizQuestionOption $quizquestionoption): void
    {
        QuizCacheService::clearQuizQuestionOptionCached();
    }
}
