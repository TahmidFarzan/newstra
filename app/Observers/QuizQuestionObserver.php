<?php
namespace App\Observers;

use App\Models\QuizQuestion;
use App\Services\Cache\QuizCacheService;

class QuizQuestionObserver
{

    public function saved(QuizQuestion $quizquestion): void
    {
        QuizCacheService::clearQuizQuestionCached();
    }

    public function deleted(QuizQuestion $quizquestion): void
    {
        QuizCacheService::clearQuizQuestionCached();
    }
}
