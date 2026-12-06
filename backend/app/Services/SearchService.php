<?php
namespace App\Services;

use Illuminate\Support\Collection;

/**
 * Fuzzy search. Four signals, ranked in order:
 * 1. exact partial match in the title (ILIKE) comes first,
 * 2. an alias match (the abbreviations people type, like "gta"),
 * 3. pg_trgm similarity catches typos like "withcer",
 * 4. word similarity catches a mistyped word inside a long title.
 * Limits: aliases are a hand kept list, not magic. A short name that
 * nobody added as an alias will not match. No meaning based matching:
 * "football game" will not find a football title unless the words
 * appear in its title or aliases.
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
                    ->orWhere('aliases', 'ILIKE', $like)
                    ->orWhereRaw('similarity(title, ?) > 0.18', [$term])
                    ->orWhereRaw('word_similarity(?, title) > 0.35', [$term]);
            })
            ->orderByRaw('CASE WHEN title ILIKE ? THEN 0 WHEN aliases ILIKE ? THEN 1 ELSE 2 END', [$like, $like])
            ->orderByDesc('sim')
            ->orderByDesc('sales_count')
            ->take($limit)
            ->get();
    }
}
