<?php

declare(strict_types=1);

namespace App\Infrastructure\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="shoppingcart")
 * @ORM\Entity
 */
final class ShoppingCart
{
    /**
     * @var int
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer", nullable=false)
     */
    public $shoppingcartid;

    /**
     * @var ShoppingCartLine[]
     * @ORM\OneToMany(targetEntity="App\Infrastructure\Entity\ShoppingCartLine", mappedBy="shoppingCart")
     */
    public $lines;

    public function __construct()
    {
        $this->lines = new ArrayCollection;
    }

    /**
     * @return int
     */
    public function getTotal(): int
    {
        $total = 0;

        foreach ($this->lines as $line)
        {
            /** @var ShoppingCartLine $line */
            foreach ($line->items as $item) {
                /** @var ShoppingCartItem $item */
                $total += $item->getSubtotal();
            }
        }

        return $total;
    }
}
