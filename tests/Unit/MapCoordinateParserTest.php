<?php

namespace Tests\Unit;

use App\Services\Maps\MapCoordinateParser;
use PHPUnit\Framework\TestCase;

class MapCoordinateParserTest extends TestCase
{
    public function test_parses_google_maps_at_format(): void
    {
        $coords = MapCoordinateParser::parseFromUrl('https://www.google.com/maps/place/Bandung/@-6.8794123,107.6048912,17z/data=!3m1!4b1');

        $this->assertNotNull($coords);
        $this->assertSame(-6.8794123, $coords['latitude']);
        $this->assertSame(107.6048912, $coords['longitude']);
    }

    public function test_parses_google_maps_query_format(): void
    {
        $coords = MapCoordinateParser::parseFromUrl('https://maps.google.com/?q=-6.2087634,106.845599');

        $this->assertNotNull($coords);
        $this->assertSame(-6.2087634, $coords['latitude']);
        $this->assertSame(106.845599, $coords['longitude']);
    }

    public function test_returns_null_for_non_coordinate_url(): void
    {
        $this->assertNull(MapCoordinateParser::parseFromUrl('https://maps.google.com/?q=Pendopo+Ciumbuleuit+Bandung'));
        $this->assertNull(MapCoordinateParser::parseFromUrl(null));
    }
}
