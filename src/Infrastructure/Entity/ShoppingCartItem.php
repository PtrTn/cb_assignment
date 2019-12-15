<?php

declare(strict_types=1);

namespace App\Infrastructure\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="shoppingcart_item", indexes={@ORM\Index(name="shoppingcartitem", columns={"shoppingcartlineid"})})
 * @ORM\Entity
 */
final class ShoppingCartItem
{
    /** @var string */
    const PRODUCTCLASS_PHYSICAL = 'physical';

    /** @var string */
    const PRODUCTCLASS_INSURANCE = 'insurance';

    /** @var string */
    const PRODUCTLCASS_SERVICE = 'service';

    /**
     * @var int
     *
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer", nullable=false)
     */
    public $shoppingcartitemid;

    /**
     * @var int
     * @ORM\Column(type="integer", nullable=false)
     */
    public $quantity;

    /**
     * @var int
     * @ORM\Column(type="integer", nullable=false)
     */
    public $unitprice;

    /**
     * @var string
     * @ORM\Column(type="string", length=255, nullable=false)
     */
    public $productname;

    /**
     * @var string
     * @ORM\Column(type="string", length=255, nullable=false)
     */
    public $productclass;

    /**
     * @var ShoppingCartLine
     * @ORM\ManyToOne(targetEntity="App\Infrastructure\Entity\ShoppingCartLine", inversedBy="items")
     * @ORM\JoinColumn(name="shoppingcartlineid", referencedColumnName="shoppingcartlineid")
     */
    public $line;

    /**
     * @return int
     */
    public function getSubtotal(): int
    {
        return $this->quantity * $this->unitprice;
    }
}
