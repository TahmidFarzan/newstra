<?php

namespace Tests\Unit;

use App\Helpers\CacheHelper;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class CacheHelperTest extends TestCase
{
    public function test_equivalent_associative_parameters_have_the_same_hash(): void
    {
        $first = [
            'page' => 1,
            'filters' => ['category_id' => 4, 'active' => true],
            'per_page' => 10,
        ];
        $second = [
            'per_page' => 10,
            'filters' => ['active' => true, 'category_id' => 4],
            'page' => 1,
        ];

        $this->assertSame(CacheHelper::hash($first), CacheHelper::hash($second));
    }

    public function test_hash_preserves_types_empty_values_and_list_order(): void
    {
        $values = [null, '', 0, '0', false, [], [1, 2], [2, 1]];
        $hashes = array_map(CacheHelper::hash(...), $values);

        $this->assertCount(count($values), array_unique($hashes));
    }

    public function test_keys_distinguish_resources_models_actions_and_parameters(): void
    {
        $key = CacheHelper::key('layout', CacheHelper::MODEL_MENU, 'items', ['page' => 1]);

        $this->assertSame(
            $key,
            CacheHelper::key('layout', CacheHelper::MODEL_MENU, 'items', ['page' => 1])
        );
        $this->assertNotSame($key, CacheHelper::key('site', CacheHelper::MODEL_MENU, 'items', ['page' => 1]));
        $this->assertNotSame($key, CacheHelper::key('layout', CacheHelper::MODEL_PAGE, 'items', ['page' => 1]));
        $this->assertNotSame($key, CacheHelper::key('layout', CacheHelper::MODEL_MENU, 'records', ['page' => 1]));
        $this->assertNotSame($key, CacheHelper::key('layout', CacheHelper::MODEL_MENU, 'items', ['page' => 2]));
        $this->assertNotSame(
            CacheHelper::key('page', CacheHelper::MODEL_PAGE, 'record-by-id', ['identity' => '42']),
            CacheHelper::key('page', CacheHelper::MODEL_PAGE, 'record-by-slug', ['identity' => '42'])
        );
    }

    public function test_tags_are_normalized_and_deduplicated(): void
    {
        $this->assertSame(
            ['news-cache', 'model4'],
            CacheHelper::tags(['News Cache', 'news-cache', 'NEWS_cache', 'Model:4'])
        );
    }

    public function test_request_fingerprint_keeps_only_selected_inputs_and_ignores_token(): void
    {
        $first = Request::create('/', 'GET', [
            'page' => '1',
            'per_page' => '10',
            '_token' => 'secret-one',
            'search' => 'ignored',
        ]);
        $second = Request::create('/', 'GET', [
            'per_page' => '10',
            '_token' => 'secret-two',
            'page' => '1',
        ]);

        $this->assertSame(
            CacheHelper::requestFingerprint($first, only: ['page', 'per_page']),
            CacheHelper::requestFingerprint($second, only: ['page', 'per_page'])
        );
        $this->assertNotSame(
            CacheHelper::requestFingerprint($first, only: ['page']),
            CacheHelper::requestFingerprint($second, only: ['per_page'])
        );
    }

    public function test_all_helper_methods_are_static(): void
    {
        $reflection = new ReflectionClass(CacheHelper::class);

        foreach ($reflection->getMethods() as $method) {
            $this->assertTrue($method->isStatic(), $method->getName());
        }
    }
}
