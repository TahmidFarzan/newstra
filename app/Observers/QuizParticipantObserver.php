<?php
namespace App\Observers;

use App\Models\QuizParticipant;
use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use Illuminate\Support\Str;

class QuizParticipantObserver
{

    public function saved(QuizParticipant $quizparticipant): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_PARTICIPANT]));
    }

    public function deleted(QuizParticipant $quizparticipant): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_PARTICIPANT]));
    }
}
