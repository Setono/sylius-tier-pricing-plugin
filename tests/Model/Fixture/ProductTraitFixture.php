<?php

declare(strict_types=1);

namespace Setono\SyliusTierPricingPlugin\Tests\Model\Fixture;

use Setono\SyliusTierPricingPlugin\Model\ProductInterface;
use Setono\SyliusTierPricingPlugin\Model\ProductTrait;
use Sylius\Component\Core\Model\Product as BaseProduct;

final class ProductTraitFixture extends BaseProduct implements ProductInterface
{
    use ProductTrait;

    public function __construct()
    {
        parent::__construct();

        $this->initializePriceTiers();
    }
}
