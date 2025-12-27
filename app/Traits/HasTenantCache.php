<?php

declare(strict_types=1);

namespace App\Traits;

use App\Services\TenantCacheService;
use Illuminate\Support\Facades\App;

/**
 * Trait HasTenantCache
 * 
 * Provides automatic cache invalidation for Eloquent models in a multi-tenant environment.
 * This trait adheres to the observer pattern by hooking into model events.
 *
 * @package App\Traits
 */
trait HasTenantCache
{
    /**
     * Boot the trait and register model event listeners.
     *
     * @return void
     */
    public static function bootHasTenantCache(): void
    {
        // Invalidate cache when a model is created
        static::created(function ($model) {
            $model->invalidateTenantCache();
        });

        // Invalidate cache when a model is updated
        static::updated(function ($model) {
            $model->invalidateTenantCache();
        });

        // Invalidate cache when a model is deleted
        static::deleted(function ($model) {
            $model->invalidateTenantCache();
        });
    }

    /**
     * Get the cache service instance.
     *
     * @return TenantCacheService
     */
    protected function getCacheService(): TenantCacheService
    {
        return App::make(TenantCacheService::class);
    }

    /**
     * Get the cache key prefix for this model.
     *
     * @return string
     */
    public function getCacheKeyPrefix(): string
    {
        return strtolower(class_basename(static::class)) . 's';
    }

    /**
     * Get the cache key for this specific model instance.
     *
     * @return string
     */
    public function getCacheKey(): string
    {
        return $this->getCacheKeyPrefix() . '.' . $this->getKey();
    }

    /**
     * Get the cache keys that should be invalidated for this model.
     * Override this method in your model to customize invalidation.
     *
     * @return array
     */
    public function getCacheKeysToInvalidate(): array
    {
        $prefix = $this->getCacheKeyPrefix();
        
        return [
            $this->getCacheKey(),       // Individual model cache
            "{$prefix}.active",         // Active list cache
            "{$prefix}.all",            // All items cache
        ];
    }

    /**
     * Invalidate all related caches for this model.
     *
     * @return void
     */
    public function invalidateTenantCache(): void
    {
        $cacheService = $this->getCacheService();
        $keys = $this->getCacheKeysToInvalidate();
        
        $cacheService->forgetMany($keys);
    }

    /**
     * Manually clear all caches for this model type.
     *
     * @return void
     */
    public static function clearAllCache(): void
    {
        $instance = new static;
        $cacheService = $instance->getCacheService();
        $prefix = $instance->getCacheKeyPrefix();
        
        $cacheService->forgetMany([
            "{$prefix}.active",
            "{$prefix}.all",
        ]);
    }
}
