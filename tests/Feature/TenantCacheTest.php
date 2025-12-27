<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TenantCacheTest extends TestCase
{
    protected $tenantA;
    protected $tenantB;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Clean up any existing test tenants
        if (Tenant::find('cache_test_a')) Tenant::find('cache_test_a')->delete();
        if (Tenant::find('cache_test_b')) Tenant::find('cache_test_b')->delete();

        // Create two tenants for cache isolation testing
        $this->tenantA = Tenant::create(['id' => 'cache_test_a']);
        $this->tenantA->domains()->create(['domain' => 'cache_test_a.localhost']);

        $this->tenantB = Tenant::create(['id' => 'cache_test_b']);
        $this->tenantB->domains()->create(['domain' => 'cache_test_b.localhost']);
    }

    protected function tearDown(): void
    {
        if (Tenant::find('cache_test_a')) Tenant::find('cache_test_a')->delete();
        if (Tenant::find('cache_test_b')) Tenant::find('cache_test_b')->delete();
        parent::tearDown();
    }

    public function test_cache_is_isolated_between_tenants(): void
    {
        // 1. Create products in Tenant A
        tenancy()->initialize($this->tenantA);
        Product::create([
            'name' => 'Cached Product A',
            'price' => 100,
            'stock' => 10,
            'is_active' => true,
        ]);
        tenancy()->end();

        // 2. Create different products in Tenant B
        tenancy()->initialize($this->tenantB);
        Product::create([
            'name' => 'Cached Product B',
            'price' => 200,
            'stock' => 5,
            'is_active' => true,
        ]);
        tenancy()->end();

        // 3. Call API for Tenant A - should cache products for Tenant A
        $responseA1 = $this->get('http://cache_test_a.localhost/api/products');
        $responseA1->assertStatus(200);
        $responseA1->assertJsonFragment(['name' => 'Cached Product A']);
        $responseA1->assertJsonMissing(['name' => 'Cached Product B']);

        // 4. Call API for Tenant B - should cache products for Tenant B (separate cache)
        $responseB1 = $this->get('http://cache_test_b.localhost/api/products');
        $responseB1->assertStatus(200);
        $responseB1->assertJsonFragment(['name' => 'Cached Product B']);
        $responseB1->assertJsonMissing(['name' => 'Cached Product A']);

        // 5. Second call for Tenant A - should return cached data (not Tenant B's data)
        $responseA2 = $this->get('http://cache_test_a.localhost/api/products');
        $responseA2->assertStatus(200);
        $responseA2->assertJsonFragment(['name' => 'Cached Product A']);
        $responseA2->assertJsonMissing(['name' => 'Cached Product B']);
    }

    public function test_cache_is_invalidated_on_product_create(): void
    {
        // 1. Initialize Tenant A and create initial product
        tenancy()->initialize($this->tenantA);
        Product::create([
            'name' => 'Initial Product',
            'price' => 100,
            'stock' => 10,
            'is_active' => true,
        ]);
        tenancy()->end();

        // 2. First API call to populate cache
        $response1 = $this->get('http://cache_test_a.localhost/api/products');
        $response1->assertStatus(200);
        $response1->assertJsonFragment(['name' => 'Initial Product']);
        $response1->assertJsonMissing(['name' => 'New Product']);

        // 3. Create a new product (should invalidate cache via trait)
        tenancy()->initialize($this->tenantA);
        Product::create([
            'name' => 'New Product',
            'price' => 150,
            'stock' => 5,
            'is_active' => true,
        ]);
        tenancy()->end();

        // 4. Second API call should show the new product (cache invalidated)
        $response2 = $this->get('http://cache_test_a.localhost/api/products');
        $response2->assertStatus(200);
        $response2->assertJsonFragment(['name' => 'Initial Product']);
        $response2->assertJsonFragment(['name' => 'New Product']);
    }

    public function test_cache_is_invalidated_on_product_update(): void
    {
        // 1. Initialize Tenant A and create product
        tenancy()->initialize($this->tenantA);
        $product = Product::create([
            'name' => 'Original Name',
            'price' => 100,
            'stock' => 10,
            'is_active' => true,
        ]);
        tenancy()->end();

        // 2. First API call to populate cache
        $response1 = $this->get('http://cache_test_a.localhost/api/products');
        $response1->assertStatus(200);
        $response1->assertJsonFragment(['name' => 'Original Name']);

        // 3. Update the product (should invalidate cache via trait)
        tenancy()->initialize($this->tenantA);
        $product->update(['name' => 'Updated Name']);
        tenancy()->end();

        // 4. Second API call should show the updated name (cache invalidated)
        $response2 = $this->get('http://cache_test_a.localhost/api/products');
        $response2->assertStatus(200);
        $response2->assertJsonFragment(['name' => 'Updated Name']);
        $response2->assertJsonMissing(['name' => 'Original Name']);
    }

    public function test_cache_is_invalidated_on_product_delete(): void
    {
        // 1. Initialize Tenant A and create product
        tenancy()->initialize($this->tenantA);
        $product = Product::create([
            'name' => 'Product To Delete',
            'price' => 100,
            'stock' => 10,
            'is_active' => true,
        ]);
        tenancy()->end();

        // 2. First API call to populate cache
        $response1 = $this->get('http://cache_test_a.localhost/api/products');
        $response1->assertStatus(200);
        $response1->assertJsonFragment(['name' => 'Product To Delete']);

        // 3. Delete the product (should invalidate cache via trait)
        tenancy()->initialize($this->tenantA);
        $product->delete();
        tenancy()->end();

        // 4. Second API call should not show deleted product (cache invalidated)
        $response2 = $this->get('http://cache_test_a.localhost/api/products');
        $response2->assertStatus(200);
        $response2->assertJsonMissing(['name' => 'Product To Delete']);
    }
}
