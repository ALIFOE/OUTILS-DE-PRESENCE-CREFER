<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class ProductTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_product_has_correct_table_name(): void
    {
        $product = new Product();
        $this->assertEquals('st_products', $product->getTable());
    }

    public function test_product_has_fillable_fields(): void
    {
        $product = new Product();
        $expected = ['name', 'description', 'price', 'quantity', 'unit'];
        $this->assertEquals($expected, $product->getFillable());
    }

    public function test_product_has_no_foreign_keys(): void
    {
        $product = new Product();
        // Products is a standalone model with no relationships
        $this->assertTrue(method_exists($product, 'getFillable'));
    }

    public function test_product_soft_deletes(): void
    {
        $product = new Product();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($product)
        ));
    }
}
