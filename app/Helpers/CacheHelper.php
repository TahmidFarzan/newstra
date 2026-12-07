<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class CacheHelper
{
    public const RESOURCE_SITE = 'site';

    public const RESOURCE_LAYOUT = 'layout';

    public const RESOURCE_PAGE = 'page';

    public const RESOURCE_HOME_PAGE = 'home-page';

    public const RESOURCE_FEED = 'feed';

    public const RESOURCE_SITEMAP = 'sitemap';

    public const MODEL_PAGE = 'page';

    public const MODEL_PRODUCT = 'product';

    public const MODEL_NEWS = 'news';

    public const MODEL_CATEGORY = 'category';

    public const MODEL_TAG = 'tag';

    public const MODEL_MENU = 'menu';

    public const MODEL_MENU_ITEM = 'menu-item';

    public const MODEL_MENU_TYPE = 'menu-type';

    public const MODEL_SETTING = 'setting';

    public const MODEL_GOOGLE_AD = 'google-ad';

    public const MODEL_NEWS_TYPE = 'news-type';

    public const MODEL_EVENT = 'event';

    public const MODEL_SURVEY = 'survey';

    public const MODEL_SURVEY_QUESTION = 'survey-question';

    public const MODEL_QUIZ = 'quiz';

    public const MODEL_QUIZ_QUESTION = 'quiz-question';

    public const MODEL_QUIZ_QUESTION_OPTION = 'quiz-question-option';

    public const MODEL_QUIZ_RESULT = 'quiz-result';

    public const MODEL_QUIZ_PARTICIPANT = 'quiz-participant';

    public const MODEL_SURVEY_QUESTION_RESULT = 'survey-question-result';

    public const MODEL_LOCATION = 'location';

    public const MODEL_CONTRIBUTOR = 'contributor';

    public const MODEL_LANGUAGE = 'language';

    public const MODEL_BREAKING_NEWS = 'breaking-news';

    public const MODEL_TREND = 'trend';

    public const MODEL_NEWS_PLACEMENT = 'news-placement';

    public const MODEL_MEDIA = 'media';

    public const TAG_NEWS_POPULAR = 'news-popular';

    public static function key(string $resource, string $model, string $action, array $parameters = []): string
    {
        $key = implode(':', [$resource, $model, $action]);

        if ($parameters !== []) {
            $key .= ':'.self::hash($parameters);
        }

        return $key;
    }

    public static function tags(array $tags): array
    {
        $normalized = [];

        foreach ($tags as $tag) {
            if (! is_string($tag) && ! is_int($tag)) {
                continue;
            }

            $tag = Str::lower(Str::slug((string) $tag));

            if ($tag !== '') {
                $normalized[$tag] = $tag;
            }
        }

        return array_values($normalized);
    }

    public static function requestFingerprint(Request $request, array $except = ['_token'], array $only = []): ?string
    {
        $parameters = $request->except($except);

        if ($only !== []) {
            $parameters = array_intersect_key($parameters, array_fill_keys($only, true));
        }

        return $parameters === [] ? null : self::hash($parameters);
    }

    public static function hash(mixed $value): string
    {
        $serialized = json_encode(
            self::normalize($value),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        );

        return md5($serialized);
    }

    private static function normalize(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        if (array_is_list($value)) {
            return array_map(self::normalize(...), $value);
        }

        ksort($value, SORT_STRING);

        foreach ($value as $key => $item) {
            $value[$key] = self::normalize($item);
        }

        return $value;
    }
}
