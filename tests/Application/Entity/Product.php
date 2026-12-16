<?php

declare(strict_types=1);

namespace Setono\SyliusTierPricingPlugin\Tests\Application\Entity;

use Doctrine\ORM\Mapping as ORM;
use Setono\SyliusTierPricingPlugin\Model\ProductInterface;
use Setono\SyliusTierPricingPlugin\Model\ProductTrait;
use Sylius\Component\Core\Model\Product as BaseProduct;

#[ORM\Table(name: 'sylius_product')]
#[ORM\Entity]
class Product extends BaseProduct implements ProductInterface
{
    use ProductTrait;

    public function __construct()
    {
        parent::__construct();

        $this->initializePriceTiers();
    }
}
