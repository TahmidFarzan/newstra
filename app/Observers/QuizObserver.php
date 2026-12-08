<?php
namespace App\Observers;

use App\Models\Quiz;
use App\Services\Cache\QuizCacheService;
use App\Jobs\DeleteQuizRelationsJob;

class QuizObserver
{

    public function saved(Quiz $quiz): void
    {
        QuizCacheService::clearCached();
    }

    public function deleted(Quiz $quiz): void
    {
        QuizCacheService::clearCached();
    }

    public function deleting(Quiz $quiz): void
    {
        DeleteQuizRelationsJob::dispatchSync($quiz->id);
    }
}
