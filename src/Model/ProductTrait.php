<?php

declare(strict_types=1);

namespace Setono\SyliusTierPricingPlugin\Model;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

trait ProductTrait
{
    /** @var Collection<array-key, PriceTierInterface> */
    #[ORM\OneToMany(targetEntity: PriceTierInterface::class, mappedBy: 'product', cascade: ['all'], orphanRemoval: true)]
    protected Collection $priceTiers;

    /**
     * @deprecated Call initializePriceTiers() from your product's own constructor instead of aliasing this one
     */
    public function __construct()
    {
        $this->initializePriceTiers();
    }

    /**
     * Not named _initializePriceTiers(): applications alias the constructor to that name, and PHP fails with a fatal
     * error when an alias has the same name as another method of the trait.
     */
    private function initializePriceTiers(): void
    {
        $this->priceTiers = new ArrayCollection();
    }

    /**
     * @return Collection<array-key, PriceTierInterface>
     */
    public function getPriceTiers(): Collection
    {
        return $this->priceTiers;
    }

    public function addPriceTier(PriceTierInterface $priceTier): void
    {
        if (!$this->priceTiers->contains($priceTier)) {
            $this->priceTiers->add($priceTier);
            $priceTier->setProduct($this);
        }
    }

    public function removePriceTier(PriceTierInterface $priceTier): void
    {
        if ($this->priceTiers->contains($priceTier)) {
            $this->priceTiers->removeElement($priceTier);
            $priceTier->setProduct(null);
        }
    }
}
