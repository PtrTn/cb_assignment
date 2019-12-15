<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Entity\Cart;
use App\Domain\Repository\CartRepository;
use App\Infrastructure\Entity\ShoppingCart;
use App\Infrastructure\Mapper\ShoppingCartMapper;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;

class ShoppingCartRepository extends ServiceEntityRepository implements CartRepository
{
    /** @var ShoppingCartMapper */
    private $mapper;

    public function __construct(ManagerRegistry $registry, ShoppingCartMapper $mapper)
    {
        parent::__construct($registry, ShoppingCart::class);
        $this->mapper = $mapper;
    }

    public function find($id, $lockMode = null, $lockVersion = null): ?Cart
    {
        /** @var ShoppingCart|null $shoppingCart */
        $shoppingCart = parent::find($id, $lockMode, $lockVersion);

        if ($shoppingCart === null) {
            return null;
        }

        return $this->mapper->map($shoppingCart);
    }
}
