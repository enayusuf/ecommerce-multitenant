<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    // We don't use RefreshDatabase standard trait because we are dealing with multi-db
    // Instead we will handle tenant creation/cleanup manually or via setUp

    protected function setUp(): void
    {
        parent::setUp();
        
        // Clean up any existing test tenants
        if (Tenant::find('test_a')) Tenant::find('test_a')->delete();
        if (Tenant::find('test_b')) Tenant::find('test_b')->delete();

        // Create two tenants
        $this->tenantA = Tenant::create(['id' => 'test_a']);
        $this->tenantA->domains()->create(['domain' => 'test_a.localhost']);

        $this->tenantB = Tenant::create(['id' => 'test_b']);
        $this->tenantB->domains()->create(['domain' => 'test_b.localhost']);
    }

    protected function tearDown(): void
    {
        if (Tenant::find('test_a')) Tenant::find('test_a')->delete();
        if (Tenant::find('test_b')) Tenant::find('test_b')->delete();
        parent::tearDown();
    }

    public function test_products_are_isolated_between_tenants()
    {
        // 1. Create a product in Tenant A
        tenancy()->initialize($this->tenantA);
        Product::create([
            'name' => 'Unique Product A',
            'price' => 100,
            'stock' => 10,
            'is_active' => true,
        ]);
        tenancy()->end();

        // 2. Verify Product A is visible in Tenant A API
        $responseA = $this->get('http://test_a.localhost/api/products');
        $responseA->assertStatus(200);
        $responseA->assertJsonFragment(['name' => 'Unique Product A']);

        // 3. Verify Product A is NOT visible in Tenant B API
        $responseB = $this->get('http://test_b.localhost/api/products');
        $responseB->assertStatus(200);
        $responseB->assertJsonMissing(['name' => 'Unique Product A']);

        // 4. Create a product in Tenant B
        tenancy()->initialize($this->tenantB);
        Product::create([
            'name' => 'Unique Product B',
            'price' => 200,
            'stock' => 5,
            'is_active' => true,
        ]);
        tenancy()->end();

        // 5. Verify Product B is visible in Tenant B API
        $responseB = $this->get('http://test_b.localhost/api/products');
        $responseB->assertStatus(200);
        $responseB->assertJsonFragment(['name' => 'Unique Product B']);
        
        // 6. Verify Product B is NOT visible in Tenant A API
        $responseA = $this->get('http://test_a.localhost/api/products');
        $responseA->assertStatus(200);
        $responseA->assertJsonMissing(['name' => 'Unique Product B']);
    }
}
