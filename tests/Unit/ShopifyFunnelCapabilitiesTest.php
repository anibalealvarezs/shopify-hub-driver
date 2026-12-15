<?php

declare(strict_types=1);

namespace Tests\Unit;

use Anibalealvarezs\ApiDriverCore\Enums\FunnelRole;
use Anibalealvarezs\ApiDriverCore\Enums\FunnelStage;
use Anibalealvarezs\ApiDriverCore\Interfaces\FunnelCapabilityProviderInterface;
use Anibalealvarezs\ShopifyHubDriver\Drivers\ShopifyDriver;
use PHPUnit\Framework\TestCase;

final class ShopifyFunnelCapabilitiesTest extends TestCase
{
    public function testShopifyCommerceFunnelCapabilities(): void
    {
        $this->assertTrue(is_subclass_of(ShopifyDriver::class, FunnelCapabilityProviderInterface::class));
        $this->assertSame([FunnelRole::COMMERCE_STORE], ShopifyDriver::getFunnelRoles());
        $this->assertFalse(ShopifyDriver::supportsObjectiveSplitting());

        $signals = ShopifyDriver::getFunnelStageSignals();
        $this->assertArrayHasKey(FunnelStage::BOFU->value, $signals);
        $this->assertSame('orders', $signals[FunnelStage::BOFU->value]['primary_metric']);
        $this->assertSame('total_sales', $signals[FunnelStage::BOFU->value]['primary_value_metric']);
        $this->assertSame('source_of_truth', $signals[FunnelStage::BOFU->value]['attribution_type']);
        $this->assertArrayHasKey(FunnelStage::RETENTION->value, $signals);

        $bridge = ShopifyDriver::getIdentityBridgeCapabilities();
        $this->assertTrue($bridge['participates_in_journeys']);
        $this->assertSame('conversion', $bridge['role']);
    }
}
