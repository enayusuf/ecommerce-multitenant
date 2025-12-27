<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\TenantCacheService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected TenantCacheService $cacheService
    ) {}

    /**
     * Display a listing of the products.
     * 
     * Products are cached for 5 minutes per tenant.
     * Cache is automatically invalidated when products are modified.
     */
    public function index(): JsonResponse
    {
        $products = $this->cacheService->remember(
            'products.active',
            fn() => Product::where('is_active', true)->get(),
            type: 'products'
        );
        
        return response()->json($products);
    }

    /**
     * Store a newly created product.
     * 
     * Cache invalidation is handled by the HasTenantCache trait.
     */
    public function store(\App\Http\Requests\StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return response()->json($product, 201);
    }

    /**
     * Display the specified product.
     * 
     * Individual products are cached for 10 minutes per tenant.
     */
    public function show(Product $product): JsonResponse
    {
        // Since we already have the product from route model binding,
        // we cache it for subsequent requests with the same ID
        $cachedProduct = $this->cacheService->remember(
            "products.{$product->id}",
            fn() => $product,
            type: 'products.single'
        );
        
        return response()->json($cachedProduct);
    }

    /**
     * Update the specified product.
     * 
     * Cache invalidation is handled by the HasTenantCache trait.
     */
    public function update(\App\Http\Requests\UpdateProductRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        return response()->json($product);
    }

    /**
     * Remove the specified product.
     * 
     * Cache invalidation is handled by the HasTenantCache trait.
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(null, 204);
    }
}
