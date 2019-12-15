<?php

declare(strict_types=1);

namespace App\Infrastructure\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="shoppingcart_line", indexes={@ORM\Index(name="shoppingcart", columns={"shoppingcartid"})})
 * @ORM\Entity
 */
final class ShoppingCartLine
{
    /**
     * @var int
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer", nullable=false)
     */
    public $shoppingcartlineid;

    /**
     * @var ShoppingCart
     * @ORM\ManyToOne(targetEntity="App\Infrastructure\Entity\ShoppingCart", inversedBy="lines")
     * @ORM\JoinColumn(name="shoppingcartid", referencedColumnName="shoppingcartid")
     */
    public $shoppingCart;

    /**
     * @var ShoppingCartItem[]
     * @ORM\OneToMany(targetEntity="App\Infrastructure\Entity\ShoppingCartItem", mappedBy="line")
     */
    public $items;

    public function __construct()
    {
        $this->items = new ArrayCollection;
    }
}
