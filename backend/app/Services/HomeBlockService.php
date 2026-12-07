<?php
namespace App\Services;

use App\Models\HomepageBlock;
use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Homepage blocks. Block titles, order and limits come from the
 * homepage_blocks table. Each block picks products its own way:
 * best sellers by sales count, deals by discount size, new releases
 * by release date, hero by biggest saving, trending by sales with a
 * recency mix.
 */
class HomeBlockService
{
    public function __construct(private CatalogService $catalog) {}

    /** @return array{block: array|null, products: Collection} */
    public function block(string $blockKey): array
    {
        $block = HomepageBlock::where('block_key', $blockKey)->where('is_enabled', true)->first();
        $limit = (int) (($block->config['limit'] ?? 10));
        $query = $this->catalog->baseQuery();

        switch ($blockKey) {
            case 'hero':
                $items = $query->get()
                    ->filter(fn (Product $p) => $p->offers->isNotEmpty())
                    ->sortByDesc(fn (Product $p) => (float) $p->base_price - (float) $p->offers->first()->price)
                    ->take($limit)
                    ->values();
                break;
            case 'best-sellers':
                $items = $query->orderByDesc('sales_count')->take($limit)->get();
                break;
            case 'deals':
                $items = $query->get()
                    ->filter(fn (Product $p) => $p->offers->isNotEmpty() && (float) $p->offers->first()->price < (float) $p->base_price)
                    ->sortByDesc(fn (Product $p) => 1 - ((float) $p->offers->first()->price / (float) $p->base_price))
                    ->take($limit)
                    ->values();
                break;
            case 'trending':
                $items = $query->orderByDesc('sales_count')->orderByDesc('release_date')->skip(3)->take($limit)->get();
                break;
            case 'new-releases':
                $items = $query->orderByDesc('release_date')->take($limit)->get();
                break;
            default:
                $items = collect();
        }

        return [
            'block' => $block ? [
                'key' => $block->block_key,
                'title' => $block->title,
                'position' => $block->position,
            ] : null,
            'products' => $items,
        ];
    }

    /**
     * All five blocks at once, for the aggregated home endpoint.
     * Same queries as block(), one call per block, so the shape and
     * the data are identical to the five single block endpoints.
     * The win is on the wire: one request and one database connection
     * instead of six, not different data.
     *
     * @return array<string, array{block: array|null, products: Collection}>
     */
    public function all(): array
    {
        $out = [];
        foreach (['hero', 'best-sellers', 'deals', 'trending', 'new-releases'] as $key) {
            $out[$key] = $this->block($key);
        }
        return $out;
    }
}
