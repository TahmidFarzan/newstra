<?php
namespace App\Services\Cache;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Language;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use Illuminate\Support\Collection;

class SurveyCacheService
{
    private static int $cachedTTL = 300;

    public static function isConnected(): bool
    {
        return CacheServerHelper::isConnected();
    }

    public static function clearCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY]));
    }

    public static function clearSurveyQuestionCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY_QUESTION]));
    }

    public static function clearSurveyQuestionResultCached(): void
    {
        CacheServerHelper::clearCachedByTag(CacheHelper::tags([CacheHelper::MODEL_SURVEY_QUESTION_RESULT]));
    }

    private static function dbSurveyBySlug(Language $language, string $slug, ): Survey
    {
        $record = Survey::query()->with([
            'surveyQuestions',
            'surveyQuestions.surveyQuestionResult',
        ])
            ->where('is_active', true);

        if ($language && $language?->id) {
            $record = $record->where('language_id', $language?->id);
        }

        $record = $record->where('slug', $slug)->firstOrFail();

        return $record;
    }

    private static function dbSurveyByDate(Language $language, string $nowDate): Collection
    {
        $records = Survey::query()->with([
            'surveyQuestions',
            'surveyQuestions.surveyQuestionResult',
        ])
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->whereDate('start_date', '<=', $nowDate)
            ->whereDate('end_date', '>=', $nowDate)
            ->where('is_active', true);

        if ($language && $language?->id) {
            $records = $records->where('language_id', $language?->id);
        }

        $records = $records->get();

        return $records;
    }

    private static function dbSurveyQuestionByQuestion(Survey $survey, string $slug): SurveyQuestion
    {
        return SurveyQuestion::query()
            ->where('survey_id', $survey->id)
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public static function getSurveyBySlug(string $key, Language $language, string $slug, ?int $cachedTTL = null): Survey
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SURVEY, 'survey-by-slug', [
            'language' => $language->id,
            'slug' => $slug,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SURVEY, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_SURVEY_QUESTION, CacheHelper::MODEL_SURVEY_QUESTION_RESULT])
        );

        if (! $record) {
            $record = static::dbSurveyBySlug($language, $slug, );

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_SURVEY, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_SURVEY_QUESTION, CacheHelper::MODEL_SURVEY_QUESTION_RESULT])
            );
        }

        return $record;
    }

    public static function getRecordsByDate(string $key, Language $language, string $nowDate, ?int $cachedTTL = null): Collection
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SURVEY, 'surveys-by-date', [
            'date' => $nowDate,
            'language' => $language->id,
        ]);

        $records = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SURVEY, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_SURVEY_QUESTION, CacheHelper::MODEL_SURVEY_QUESTION_RESULT])
        );

        if (! $records) {
            $records = static::dbSurveyByDate($language, $nowDate);

            CacheServerHelper::cachedData(
                $cacheKey,
                $records,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_SURVEY, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_SURVEY_QUESTION, CacheHelper::MODEL_SURVEY_QUESTION_RESULT])
            );
        }

        return $records;
    }

    public static function getSurveyQuestionByQuestion(string $key, Language $language, Survey $survey, string $slug, ?int $cachedTTL = null): SurveyQuestion
    {
        $cacheKey = CacheHelper::key($key, CacheHelper::MODEL_SURVEY, 'question-by-slug-for-survey', [
            'language' => $language->id,
            'slug' => $slug,
            'survey' => $survey->id,
        ]);

        $record = CacheServerHelper::getCachedData(
            $cacheKey,
            CacheHelper::tags([CacheHelper::MODEL_SURVEY, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_SURVEY_QUESTION])
        );

        if (! $record) {
            $record = static::dbSurveyQuestionByQuestion($survey, $slug);

            CacheServerHelper::cachedData(
                $cacheKey,
                $record,
                $cachedTTL ?? static::$cachedTTL,
                CacheHelper::tags([CacheHelper::MODEL_SURVEY, CacheHelper::MODEL_LANGUAGE, CacheHelper::MODEL_SURVEY_QUESTION])
            );
        }

        return $record;
    }
}
