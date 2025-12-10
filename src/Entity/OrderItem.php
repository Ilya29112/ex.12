<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class OrderItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'orderItems')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Order $order = null;

    #[ORM\ManyToOne(inversedBy: 'orderItems')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Car $car = null;

    #[ORM\Column]
    private ?int $quantity = 1;

    #[ORM\Column]
    private ?float $priceAtPurchase = null;

    public function __construct()
    {
        $this->quantity = 1;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function setOrder(?Order $order): static
    {
        $this->order = $order;
        return $this;
    }

    public function getCar(): ?Car
    {
        return $this->car;
    }

    public function setCar(?Car $car): static
    {
        $this->car = $car;
        if ($car && $car->getPrice()) {
            $this->priceAtPurchase = $car->getPrice();
        }
        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): static
    {
        $this->quantity = $quantity;
        return $this;
    }

    public function getPriceAtPurchase(): ?float
    {
        return $this->priceAtPurchase;
    }

    public function setPriceAtPurchase(float $priceAtPurchase): static
    {
        $this->priceAtPurchase = $priceAtPurchase;
        return $this;
    }

    public function getTotalPrice(): float
    {
        return $this->priceAtPurchase * $this->quantity;
    }
}
