<?php

declare(strict_types=1);

namespace Tests\Unit;

use Anibalealvarezs\ShopifyHubDriver\Drivers\ShopifyDriver;
use PHPUnit\Framework\TestCase;

final class ShopifyDriverCanonicalMetricDictionaryTest extends TestCase
{
    public function testSyncedOrderMetricsDeclareTheirProducerWithoutAliasingReportedOrders(): void
    {
        $profile = ShopifyDriver::getAggregationProfiles()[0];
        $definitions = $profile['metric_definitions'];

        self::assertSame('order_headers@1', $definitions['orders.source_orders']['producer']);
        self::assertSame('ratio_of_sums', $definitions['orders.average_order_value']['reducer']);
        self::assertSame([
            'numerator' => $definitions['orders.order_revenue']['inputs']['value'],
            'denominator' => $definitions['orders.source_orders']['inputs']['value'],
        ], $definitions['orders.average_order_value']['inputs']);
        self::assertSame(['orders'], ShopifyDriver::getCanonicalMetricDictionary()['orders']);
    }

    public function testExposesCanonicalMetricDictionary(): void
    {
        $dictionary = ShopifyDriver::getCanonicalMetricDictionary();

        $this->assertArrayHasKey('conversions', $dictionary);
        $this->assertArrayHasKey('conversion_rate', $dictionary);
        $this->assertArrayHasKey('roas_purchase', $dictionary);
        $this->assertContains('orders', $dictionary['conversions']);
    }
}

