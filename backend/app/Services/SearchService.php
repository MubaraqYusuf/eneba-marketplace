<?php
namespace App\Services;

use Illuminate\Support\Collection;

/**
 * Fuzzy search. Three signals, ranked in order:
 * 1. exact partial match in the title (ILIKE) comes first,
 * 2. pg_trgm similarity catches typos like "withcer",
 * 3. word similarity catches a mistyped word inside a long title.
 * Limits: no synonyms, no meaning based matching. "football game"
 * will not find a football title unless the words appear in it.
 */
class SearchService
{
    public function __construct(private CatalogService $catalog) {}

    public function search(string $term, int $limit = 24): Collection
    {
        $term = trim($term);
        if ($term === '') {
            return collect();
        }
        $like = '%' . $term . '%';

        return $this->catalog->baseQuery()
            ->select('products.*')
            ->selectRaw('similarity(title, ?) AS sim', [$term])
            ->where(function ($q) use ($like, $term) {
                $q->where('title', 'ILIKE', $like)
                    ->orWhereRaw('similarity(title, ?) > 0.18', [$term])
                    ->orWhereRaw('word_similarity(?, title) > 0.35', [$term]);
            })
            ->orderByRaw('CASE WHEN title ILIKE ? THEN 0 ELSE 1 END', [$like])
            ->orderByDesc('sim')
            ->orderByDesc('sales_count')
            ->take($limit)
            ->get();
    }
}
