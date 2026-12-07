<?php
namespace App\Observers;

use App\Models\Quiz;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;
use App\Jobs\DeleteQuizRelationsJob;

class QuizObserver
{

    public function saved(Quiz $quiz): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ]));
    }

    public function deleted(Quiz $quiz): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ]));
    }

    public function deleting(Quiz $quiz): void
    {
        DeleteQuizRelationsJob::dispatchSync($quiz->id);
    }
}
