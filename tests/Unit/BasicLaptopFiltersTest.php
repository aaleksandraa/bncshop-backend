<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Services\Catalog\BasicLaptopFilters;
use PHPUnit\Framework\TestCase;

class BasicLaptopFiltersTest extends TestCase
{
    public function test_laptop_categories_keep_only_basic_attributes(): void
    {
        $filters = new BasicLaptopFilters;
        $category = new Category(['full_slug' => 'it-oprema/laptopi']);

        $this->assertTrue($filters->appliesTo($category));
        $this->assertTrue($filters->allowsAttribute('RAM'));
        $this->assertTrue($filters->allowsAttribute('Proizvođač procesora'));
        $this->assertTrue($filters->allowsAttribute('Vrsta grafičke kartice'));
        $this->assertFalse($filters->allowsAttribute('Broj Neural Engine jezgri'));
        $this->assertFalse($filters->allowsAttribute('Maximum Non Operating Ambient Temperature'));
    }

    public function test_other_categories_are_not_simplified(): void
    {
        $filters = new BasicLaptopFilters;
        $category = new Category(['full_slug' => 'it-oprema/periferija/monitori']);

        $this->assertFalse($filters->appliesTo($category));
    }
}
