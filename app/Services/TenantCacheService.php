<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * TenantCacheService - A service for tenant-aware caching operations.
 * 
 * This service leverages the CacheTenancyBootstrapper from stancl/tenancy
 * which automatically tags cache entries with the current tenant ID.
 */
class TenantCacheService
{
    /**
     * Default cache TTL in seconds (5 minutes)
     */
    protected int $defaultTtl = 300;

    /**
     * Cache TTL configuration per cache type
     */
    protected array $ttlConfig = [
        'products' => 300,      // 5 minutes
        'products.single' => 600, // 10 minutes
        'categories' => 900,    // 15 minutes
        'settings' => 3600,     // 1 hour
    ];

    /**
     * Remember a value in cache with tenant-aware key.
     *
     * @param string $key Cache key
     * @param callable $callback Function to execute if cache miss
     * @param int|null $ttl Time to live in seconds (null for type-based TTL)
     * @param string|null $type Cache type for TTL lookup
     * @return mixed
     */
    public function remember(string $key, callable $callback, ?int $ttl = null, ?string $type = null): mixed
    {
        $ttl = $ttl ?? $this->getTtl($type);
        
        return Cache::remember($key, $ttl, function () use ($callback, $key) {
            Log::debug("Cache miss for key: {$key}");
            return $callback();
        });
    }

    /**
     * Store a value in cache.
     *
     * @param string $key Cache key
     * @param mixed $value Value to cache
     * @param int|null $ttl Time to live in seconds
     * @param string|null $type Cache type for TTL lookup
     * @return bool
     */
    public function put(string $key, mixed $value, ?int $ttl = null, ?string $type = null): bool
    {
        $ttl = $ttl ?? $this->getTtl($type);
        return Cache::put($key, $value, $ttl);
    }

    /**
     * Get a value from cache.
     *
     * @param string $key Cache key
     * @param mixed $default Default value if not found
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::get($key, $default);
    }

    /**
     * Check if a key exists in cache.
     *
     * @param string $key Cache key
     * @return bool
     */
    public function has(string $key): bool
    {
        return Cache::has($key);
    }

    /**
     * Forget a specific cache key.
     *
     * @param string $key Cache key
     * @return bool
     */
    public function forget(string $key): bool
    {
        Log::debug("Cache invalidated for key: {$key}");
        return Cache::forget($key);
    }

    /**
     * Forget multiple cache keys matching a pattern.
     *
     * @param array $keys Array of cache keys to forget
     * @return void
     */
    public function forgetMany(array $keys): void
    {
        foreach ($keys as $key) {
            $this->forget($key);
        }
    }

    /**
     * Invalidate all product-related caches.
     *
     * @return void
     */
    public function invalidateProducts(): void
    {
        $this->forgetMany([
            'products.active',
            'products.all',
        ]);
    }

    /**
     * Invalidate cache for a specific product.
     *
     * @param int|string $productId Product ID
     * @return void
     */
    public function invalidateProduct(int|string $productId): void
    {
        $this->forget("products.{$productId}");
        // Also invalidate list caches as they contain this product
        $this->invalidateProducts();
    }

    /**
     * Flush all cache for current tenant.
     *
     * @return bool
     */
    public function flush(): bool
    {
        Log::info("Flushing all cache for current tenant");
        return Cache::flush();
    }

    /**
     * Get TTL based on cache type or default.
     *
     * @param string|null $type Cache type
     * @return int TTL in seconds
     */
    protected function getTtl(?string $type): int
    {
        if ($type && isset($this->ttlConfig[$type])) {
            return $this->ttlConfig[$type];
        }
        return $this->defaultTtl;
    }

    /**
     * Set the default TTL.
     *
     * @param int $ttl TTL in seconds
     * @return self
     */
    public function setDefaultTtl(int $ttl): self
    {
        $this->defaultTtl = $ttl;
        return $this;
    }

    /**
     * Set TTL for a specific cache type.
     *
     * @param string $type Cache type
     * @param int $ttl TTL in seconds
     * @return self
     */
    public function setTypeTtl(string $type, int $ttl): self
    {
        $this->ttlConfig[$type] = $ttl;
        return $this;
    }
}
