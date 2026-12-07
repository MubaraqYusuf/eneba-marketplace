<?php
namespace Tests\Feature;

use App\Models\HomepageBlock;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Proves the public read cache works: the first identical request
 * runs queries, the second one returns the same JSON and runs none.
 */
class PublicCacheTest extends TestCase
{
    use RefreshDatabase;

    private function seedCatalogue(): Product
    {
        foreach (['hero', 'best-sellers', 'deals', 'trending', 'new-releases'] as $key) {
            HomepageBlock::factory()->create(['block_key' => $key]);
        }

        $first = null;
        foreach ([
            ['title' => 'Elden Ring', 'sales_count' => 500, 'base_price' => 59.99, 'offer_price' => 49.19],
            ['title' => 'Hades', 'sales_count' => 400, 'base_price' => 24.99, 'offer_price' => 20.00],
            ['title' => 'Stardew Valley', 'sales_count' => 300, 'base_price' => 13.99, 'offer_price' => 10.00],
        ] as $game) {
            $product = Product::factory()->create([
                'title' => $game['title'],
                'sales_count' => $game['sales_count'],
                'base_price' => $game['base_price'],
            ]);
            Offer::factory()->withKeys(2)->create([
                'product_id' => $product->id,
                'price' => $game['offer_price'],
            ]);
            $first ??= $product;
        }

        return $first;
    }

    public function test_second_home_request_is_served_from_cache(): void
    {
        $this->seedCatalogue();

        DB::enableQueryLog();
        $first = $this->getJson('/api/home')->assertOk();
        $this->assertGreaterThan(0, count(DB::getQueryLog()), 'First home request ran no queries');

        DB::flushQueryLog();
        $second = $this->getJson('/api/home')->assertOk();
        $this->assertSame($first->json(), $second->json());
        $this->assertCount(0, DB::getQueryLog(), 'Second home request still hit the database');
    }

    public function test_second_products_list_request_is_served_from_cache(): void
    {
        $this->seedCatalogue();

        DB::enableQueryLog();
        $first = $this->getJson('/api/products?per_page=2&page=1')->assertOk();
        $this->assertGreaterThan(0, count(DB::getQueryLog()), 'First list request ran no queries');

        DB::flushQueryLog();
        $second = $this->getJson('/api/products?per_page=2&page=1')->assertOk();
        $this->assertSame($first->json(), $second->json());
        $this->assertCount(0, DB::getQueryLog(), 'Second list request still hit the database');

        // A different page is a different cache entry, not the
        // first page served again.
        $pageTwo = $this->getJson('/api/products?per_page=2&page=2')->assertOk()->json();
        $this->assertNotSame(
            collect($first->json('data'))->pluck('slug')->all(),
            collect($pageTwo['data'])->pluck('slug')->all()
        );
    }

    public function test_second_product_detail_request_is_served_from_cache(): void
    {
        $product = $this->seedCatalogue();

        DB::enableQueryLog();
        $first = $this->getJson("/api/products/{$product->slug}")->assertOk();
        $this->assertGreaterThan(0, count(DB::getQueryLog()), 'First detail request ran no queries');

        DB::flushQueryLog();
        $second = $this->getJson("/api/products/{$product->slug}")->assertOk();
        $this->assertSame($first->json(), $second->json());
        $this->assertCount(0, DB::getQueryLog(), 'Second detail request still hit the database');
    }
}
