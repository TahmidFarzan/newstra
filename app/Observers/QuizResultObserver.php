<?php
namespace App\Observers;

use App\Models\QuizResult;
use App\Services\Cache\QuizCacheService;

class QuizResultObserver
{

    public function saved(QuizResult $quizresult): void
    {
        QuizCacheService::clearQuizResultCached();
    }

    public function deleted(QuizResult $quizresult): void
    {
        QuizCacheService::clearQuizResultCached();
    }
}
