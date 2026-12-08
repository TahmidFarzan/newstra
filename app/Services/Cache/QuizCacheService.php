<?php

namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Language;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizParticipant;
use App\Models\QuizResult;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class QuizCacheService
{
    private static int $cachedTTL = 300;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ]));
    }

    public static function clearQuizQuestionCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_QUESTION]));
    }

    public static function clearQuizQuestionOptionCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_QUESTION_OPTION]));
    }

    public static function clearQuizResultCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_RESULT]));
    }

    public static function clearQuizParticipantCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_QUIZ_PARTICIPANT]));
    }

    private static function dbQuizBySlug(Language $language, string $slug): Quiz
    {
        $record = Quiz::query()->with([
            'language',
            'quizQuestions',
            'quizQuestions.quizQuestionOptions',
        ])
            ->where('is_active', true);

        if ($language && $language?->id) {
            $record = $record->where('language_id', $language?->id);
        }

        $record = $record->where('slug', $slug)->firstOrFail();

        return $record;
    }

    private static function dbQuizzesByDate(Language $language, string $nowDate, Request|null $request = null): Collection
    {
        $showBellowEvent = false;
        $request ??= request();

        $records = Quiz::query()->with([
            'language',
        ])
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->whereDate('start_date', '<=', $nowDate)
            ->whereDate('end_date', '>=', $nowDate)
            ->where('is_active', true);

        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        if ($request->filled("show_bellow_event")) {
            $showBellowEvent = $request->input("show_bellow_event", false);
        }

        $records->where('show_bellow_event', $showBellowEvent);

        $records = $records->get();

        return $records;
    }

    private static function dbQuizQuestionByQuiz(Language $language, Quiz $quiz, Request | null $request = null, string|int $perPage = 10): LengthAwarePaginator
    {
        $records = QuizQuestion::query()->with([
            'quizQuestions',
            'quiz.language',
            'quizQuestionOptions',
        ]);

        $records = $records->where('quiz_id', $quiz->id);

        $records = $records->whereRelation('quiz', 'language_id', $language->id);

        $records = $records->where('quiz_id', $quiz->id)->paginate($perPage);

        return $records;
    }

    private static function dbQuizWinnerResultsByQuiz(Quiz $quiz)
    {
        return QuizResult::with(["quizParticipant"])
            ->where('quiz_id', $quiz->id)
            ->orderByDesc('total_point')
            ->orderBy('duration')
            ->take($quiz->max_winner ?? 1)->get();
    }

    private static function dbPreviousQuiz(Language $language, string $nowDate): ?Quiz
    {
        return Quiz::query()
            ->with([
                'language',
                'quizQuestions',
            ])
            ->where('language_id', $language->id)
            ->whereDate('end_date', '<', $nowDate)
            ->where('is_active', true)
            ->orderBy('end_date',"desc")
            ->orderBy('id',"desc")
            ->first() ?? null;
    }

    public static function getQuizBySlug(string $key, Language $language, string $slug, ?int $cachedTTL = null): Quiz
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_QUIZ, 'quiz-by-slug', [
            'language' => $language->id,
            'slug' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_QUIZ_QUESTION, CacheHelper::MODEL_QUIZ_QUESTION_OPTION])
        );

        if (! $record) {
            $record = static::dbQuizBySlug($language, $slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_QUIZ_QUESTION, CacheHelper::MODEL_QUIZ_QUESTION_OPTION])
            );
        }

        return $record;
    }

    public static function getPreviousQuiz(string $key, Language $language, string $nowDate, ?int $cachedTTL = null): Quiz
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_QUIZ, 'previous-quiz', [
            'date' => $nowDate,
            'language' => $language->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_QUIZ_QUESTION])
        );

        if (! $record) {
            $record = static::dbPreviousQuiz($language, $nowDate);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_QUIZ_QUESTION])
            );
        }

        return $record;
    }


    public static function getQuizzesByDate(string $key, Language $language, string $nowDate, Request|null $request = null, ?int $cachedTTL = null): Collection
    {
        $request ??= request();
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_QUIZ, 'quizzes-by-date', [
            'date' => $nowDate,
            'language' => $language->id,
            'request' => CacheHelper::requestFingerprint($request, only: ['show_bellow_event']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_LANGUAGE])
        );

        if (! $records) {
            $records = static::dbQuizzesByDate($language, $nowDate, $request);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_LANGUAGE])
            );
        }

        return $records;
    }

    public static function getQuizQuestionsByQuiz(string $key, Language $language, Quiz $quiz, ?Request $request = null, ?int $cachedTTL = null): LengthAwarePaginator
    {
        $perPage = 10;
        $request ??= request();
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_QUIZ, 'questions-by-quiz', [
            'language' => $language->id,
            'quiz' => $quiz->id,
            'per_page' => $perPage,
            'request' => CacheHelper::requestFingerprint($request, only: ['page']),
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_QUIZ_QUESTION, CacheHelper::MODEL_QUIZ_QUESTION_OPTION])
        );

        if (! $records) {
            $records = static::dbQuizQuestionByQuiz($language, $quiz, $request, $perPage);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_QUIZ_QUESTION, CacheHelper::MODEL_QUIZ_QUESTION_OPTION])
            );
        }

        return $records;
    }

    public static function getQuizWinnerResultsByQuiz(string $key, Language $language, Quiz $quiz, ?int $cachedTTL = null)
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_QUIZ, 'winner-results-by-quiz', [
            'language' => $language->id,
            'quiz' => $quiz->id,
        ]);

        $quizWinners = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_QUIZ_QUESTION, CacheHelper::MODEL_QUIZ_QUESTION_OPTION, CacheHelper::MODEL_QUIZ_RESULT, CacheHelper::MODEL_QUIZ_PARTICIPANT])
        );

        if (! $quizWinners) {
            $quizWinners = static::dbQuizWinnerResultsByQuiz($quiz);

            CacheServerHelper::cachedData(
                $cacheKey,
                $quizWinners,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_QUIZ, CacheHelper::MODEL_QUIZ_QUESTION, CacheHelper::MODEL_QUIZ_QUESTION_OPTION, CacheHelper::MODEL_QUIZ_RESULT, CacheHelper::MODEL_QUIZ_PARTICIPANT])
            );
        }

        return $quizWinners;
    }
}
