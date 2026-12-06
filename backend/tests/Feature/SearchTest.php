<?php
namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(string $title): Product
    {
        $product = Product::factory()->create(['title' => $title]);
        Offer::factory()->withKeys(3)->create(['product_id' => $product->id]);
        return $product;
    }

    public function test_typo_search_finds_the_witcher(): void
    {
        $this->makeProduct('The Witcher 3: Wild Hunt');
        $this->makeProduct('Cyberpunk 2077');
        $this->makeProduct('Portal 2');

        $response = $this->getJson('/api/search?q=withcer');
        $response->assertOk();
        $titles = collect($response->json('results'))->pluck('title');
        $this->assertTrue($titles->contains('The Witcher 3: Wild Hunt'), 'Typo search did not find The Witcher. Got: ' . $titles->implode(', '));
        $this->assertEquals('The Witcher 3: Wild Hunt', $titles->first());
    }

    public function test_partial_search_finds_elden_ring(): void
    {
        $this->makeProduct('Elden Ring');
        $this->makeProduct('Dark Souls III');

        $response = $this->getJson('/api/search?q=elden');
        $response->assertOk();
        $this->assertEquals('Elden Ring', $response->json('results.0.title'));
    }

    public function test_multi_word_typo_search(): void
    {
        $this->makeProduct("Baldur's Gate 3");
        $this->makeProduct('Hades');

        $response = $this->getJson('/api/search?q=baldurs%20gte');
        $response->assertOk();
        $titles = collect($response->json('results'))->pluck('title');
        $this->assertTrue($titles->contains("Baldur's Gate 3"), 'Multi word typo search failed. Got: ' . $titles->implode(', '));
    }

    public function test_empty_query_returns_no_results(): void
    {
        $this->makeProduct('Hades');
        $this->getJson('/api/search?q=')->assertOk()->assertJson(['results' => []]);
    }
}
