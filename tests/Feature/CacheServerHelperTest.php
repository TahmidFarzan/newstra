<?php

namespace Tests\Feature;

use App\Helpers\CacheHelper;
use App\Helpers\CacheServerHelper;
use App\Models\Category;
use App\Models\Language;
use App\Observers\CategoryObserver;
use App\Providers\AppServiceProvider;
use App\Services\Cache\NewsCacheService;
use DateTimeInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class CacheServerHelperTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'cache.cache_enable' => true,
            'cache.default' => 'array',
        ]);

        Cache::store('array')->flush();
    }

    public function test_canonical_key_can_be_read_written_and_cleared_through_cache_server_helper(): void
    {
        $key = CacheHelper::key(CacheHelper::RESOURCE_PAGE, CacheHelper::MODEL_PAGE, 'records', ['page' => 1]);
        $tags = CacheHelper::tags([CacheHelper::MODEL_PAGE]);
        $value = ['records' => [1, 2, 3]];

        CacheServerHelper::cachedData($key, $value, 60, $tags);

        $this->assertSame($value, CacheServerHelper::getCachedData($key, $tags));

        CacheServerHelper::clearCached($key, $tags);

        $this->assertNull(CacheServerHelper::getCachedData($key, $tags));
    }

    public function test_cache_is_disabled_for_a_store_without_tag_support(): void
    {
        config([
            'cache.cache_enable' => true,
            'cache.default' => 'database',
        ]);

        (new AppServiceProvider($this->app))->boot();

        $this->assertFalse(config('cache.cache_enable'));
    }

    public function test_category_observer_flushes_only_its_model_tag(): void
    {
        config([
            'cache.cache_enable' => true,
            'cache.default' => 'redis',
        ]);

        $taggedStore = Mockery::mock();
        $taggedStore->shouldReceive('flush')->once();

        Cache::shouldReceive('put')
            ->once()
            ->with('__cache_test__', true, Mockery::type(DateTimeInterface::class));
        Cache::shouldReceive('forget')->once()->with('__cache_test__');
        Cache::shouldReceive('tags')->once()->with(['category'])->andReturn($taggedStore);

        (new CategoryObserver)->saved(new Category);
    }

    public function test_category_cache_invalidation_waits_for_transaction_commit(): void
    {
        config([
            'cache.cache_enable' => true,
            'cache.default' => 'redis',
        ]);

        $flushed = false;
        $taggedStore = Mockery::mock();
        $taggedStore->shouldReceive('flush')
            ->once()
            ->andReturnUsing(static function () use (&$flushed): void {
                $flushed = true;
            });

        Cache::shouldReceive('put')
            ->once()
            ->with('__cache_test__', true, Mockery::type(DateTimeInterface::class));
        Cache::shouldReceive('forget')->once()->with('__cache_test__');
        Cache::shouldReceive('tags')->once()->with(['category'])->andReturn($taggedStore);

        DB::transaction(function () use (&$flushed): void {
            (new CategoryObserver)->saved(new Category);

            $this->assertFalse($flushed);
        });

        $this->assertTrue($flushed);
    }

    public function test_news_cache_reads_with_related_model_invalidation_tags(): void
    {
        config([
            'cache.cache_enable' => true,
            'cache.default' => 'redis',
        ]);

        $cachedRecords = collect();
        $taggedStore = Mockery::mock();
        $taggedStore->shouldReceive('get')->once()->with(Mockery::type('string'))->andReturn($cachedRecords);

        Cache::shouldReceive('put')
            ->once()
            ->with('__cache_test__', true, Mockery::type(DateTimeInterface::class));
        Cache::shouldReceive('forget')->once()->with('__cache_test__');
        Cache::shouldReceive('tags')
            ->once()
            ->with(['news', 'language', 'category', 'contributor', 'event', 'location', 'news-type', 'tag', 'trend', 'news-placement', 'media'])
            ->andReturn($taggedStore);

        $language = new Language;
        $language->id = 2;

        $service = app(NewsCacheService::class);

        $this->assertSame($cachedRecords, $service->getLatestRecord(CacheHelper::RESOURCE_PAGE, $language, 15));
    }
}
