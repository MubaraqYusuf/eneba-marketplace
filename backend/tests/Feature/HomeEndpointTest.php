<?php
namespace Tests\Feature;

use App\Models\HomepageBlock;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeEndpointTest extends TestCase
{
    use RefreshDatabase;

    private function seedHome(): void
    {
        foreach (['hero', 'best-sellers', 'deals', 'trending', 'new-releases'] as $key) {
            HomepageBlock::factory()->create(['block_key' => $key]);
        }

        // Five products, so every block has content: trending skips
        // the first three, deals needs an offer below the base price.
        $games = [
            ['title' => 'Elden Ring', 'genre' => 'RPG', 'sales_count' => 500, 'release_date' => '2022-02-25', 'base_price' => 59.99, 'offer_price' => 49.19, 'region' => 'Global'],
            ['title' => 'Hades', 'genre' => 'RPG', 'sales_count' => 400, 'release_date' => '2020-09-17', 'base_price' => 24.99, 'offer_price' => 20.00, 'region' => 'Europe'],
            ['title' => 'Stardew Valley', 'genre' => 'Simulation', 'sales_count' => 300, 'release_date' => '2016-02-26', 'base_price' => 13.99, 'offer_price' => 10.00, 'region' => 'Global'],
            ['title' => 'Portal 2', 'genre' => 'Strategy', 'sales_count' => 200, 'release_date' => '2011-04-19', 'base_price' => 9.99, 'offer_price' => 7.50, 'region' => 'Europe'],
            ['title' => 'Terraria', 'genre' => 'Simulation', 'sales_count' => 100, 'release_date' => '2011-05-16', 'base_price' => 9.99, 'offer_price' => 8.19, 'region' => 'Global'],
        ];

        foreach ($games as $game) {
            $product = Product::factory()->create([
                'title' => $game['title'],
                'genre' => $game['genre'],
                'sales_count' => $game['sales_count'],
                'release_date' => $game['release_date'],
                'base_price' => $game['base_price'],
            ]);
            Offer::factory()->withKeys(2)->create([
                'product_id' => $product->id,
                'price' => $game['offer_price'],
                'region' => $game['region'],
            ]);
        }
    }

    public function test_aggregated_home_endpoint_returns_all_five_blocks_and_facets(): void
    {
        $this->seedHome();

        $response = $this->getJson('/api/home');
        $response->assertOk();

        $json = $response->json();
        foreach (['hero', 'best-sellers', 'deals', 'trending', 'new-releases'] as $key) {
            $this->assertArrayHasKey($key, $json, "Home response is missing block {$key}");
            $this->assertNotNull($json[$key]['block'], "Block {$key} has no block meta");
            $this->assertSame($key, $json[$key]['block']['key']);
            $this->assertIsArray($json[$key]['products']);
            $this->assertNotEmpty($json[$key]['products'], "Block {$key} has no products");
        }

        $this->assertArrayHasKey('facets', $json);
        $this->assertContains('RPG', $json['facets']['genres']);
        $this->assertContains('Global', $json['facets']['regions']);
        $this->assertIsArray($json['facets']['platforms']);
    }

    public function test_aggregated_home_matches_the_single_block_endpoints(): void
    {
        $this->seedHome();

        $all = $this->getJson('/api/home')->json();
        foreach (['hero', 'best-sellers', 'deals', 'trending', 'new-releases'] as $key) {
            $single = $this->getJson("/api/home/{$key}")->assertOk()->json();
            $this->assertSame($single['block']['title'], $all[$key]['block']['title']);
            $this->assertSame(
                collect($single['products'])->pluck('slug')->all(),
                collect($all[$key]['products'])->pluck('slug')->all(),
                "Block {$key} differs between the aggregated and single endpoints"
            );
        }
    }

    public function test_single_block_endpoints_still_work(): void
    {
        $this->seedHome();

        foreach (['hero', 'best-sellers', 'deals', 'trending', 'new-releases'] as $key) {
            $this->getJson("/api/home/{$key}")->assertOk();
        }
    }
}
