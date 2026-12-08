<?php
namespace App\Observers;

use App\Models\QuizParticipant;
use App\Services\Cache\QuizCacheService;

class QuizParticipantObserver
{

    public function saved(QuizParticipant $quizparticipant): void
    {
        QuizCacheService::clearQuizParticipantCached();
    }

    public function deleted(QuizParticipant $quizparticipant): void
    {
        QuizCacheService::clearQuizParticipantCached();
    }
}
