<?php

namespace Tests\Unit;

use App\Models\OlxCategoryMapping;
use App\Models\Product;
use App\Services\Olx\OlxAttributeResolver;
use App\Services\Olx\OlxDescriptionBuilder;
use App\Services\Olx\OlxListingMapper;
use App\Services\Olx\OlxSyncSettings;
use Mockery;
use Tests\TestCase;

class OlxListingMapperTitleTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_olx_title_is_truncated_to_65_characters(): void
    {
        $settings = Mockery::mock(OlxSyncSettings::class);
        $settings->shouldReceive('all')->andReturn([
            'listing_type' => 'sell',
            'shipping' => 'no_shipping',
            'country_id' => 49,
            'city_id' => 133,
            'location_lat' => 43.85,
            'location_lon' => 18.40,
        ]);

        $attributes = Mockery::mock(OlxAttributeResolver::class);
        $attributes->shouldReceive('resolveForProduct')->andReturn([]);

        $descriptions = Mockery::mock(OlxDescriptionBuilder::class);
        $descriptions->shouldReceive('buildShortDescription')->andReturn('short');
        $descriptions->shouldReceive('buildDescription')->andReturn('<p>desc</p>');

        $mapper = new OlxListingMapper($settings, $attributes, $descriptions);

        $product = new Product([
            'name' => 'LAPTOP PANASONIC TOUCHBOOK CF-XZ6 I5 7300 / 8GB DDR4 / SSD 256GB / 12 TOUCH / REFURBISHED',
            'display_price' => 249,
            'regular_price' => 249,
            'available_stock' => 10,
            'on_sale' => false,
            'is_refurbished' => true,
            'sku' => '2808',
        ]);

        $mapping = new OlxCategoryMapping([
            'olx_category_id' => 39,
        ]);

        $payload = $mapper->map($product, $mapping);

        $this->assertLessThanOrEqual(65, mb_strlen((string) $payload['title']));
        $this->assertSame(
            'LAPTOP PANASONIC TOUCHBOOK CF-XZ6 I5 7300 / 8GB DDR4 / SSD 256GB',
            $payload['title'],
        );
    }
}
