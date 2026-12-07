<?php
namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Response cache for the public read-only endpoints only: the home
 * blocks, the store listing and the product detail read.
 *
 * - File driver, picked explicitly, so it works with no new
 *   infrastructure, no new env vars and no new services. The file
 *   cache lives inside the container, so a redeploy starts empty
 *   and can never serve entries from an older build.
 * - Plain arrays and scalars only go into the cache. Laravel does
 *   not unserialize objects from cache storage by default
 *   (config/cache.php sets serializable_classes to false), so a
 *   cached Eloquent model would come back as an incomplete object.
 *   Callers resolve API Resources to arrays before writing the
 *   entry, which also means a cache hit skips the resource work.
 * - One hour TTL. That is safe because the catalogue is seeded demo
 *   data: nothing in the app writes to products, offers or homepage
 *   blocks, so a cached read cannot go stale from app traffic.
 * - Never used for anything behind auth, and never for checkout,
 *   orders, login, register or search. Offer stock is counted live
 *   from available keys in OfferService and is not cached here.
 */
class PublicCache
{
    public const TTL_SECONDS = 3600;

    public static function remember(string $key, Closure $callback): mixed
    {
        return Cache::store('file')->remember($key, self::TTL_SECONDS, $callback);
    }

    /**
     * Stable key for a store listing read. Every parameter that
     * changes the response goes into the key: filters, sort, search
     * term, page and page size. Array values are sorted, so the same
     * filter set in a different order shares one entry.
     */
    public static function listKey(array $filters): string
    {
        return 'catalog:list:' . md5((string) json_encode(self::normalize($filters)));
    }

    private static function normalize(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        $normalized = [];
        foreach ($value as $k => $v) {
            $normalized[$k] = self::normalize($v);
        }

        if (array_is_list($normalized)) {
            sort($normalized);
        } else {
            ksort($normalized);
        }

        return $normalized;
    }
}
