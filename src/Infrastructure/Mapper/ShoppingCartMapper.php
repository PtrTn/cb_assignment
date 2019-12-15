<?php

declare(strict_types=1);

namespace App\Infrastructure\Mapper;

use App\Domain\Entity\Cart;
use App\Domain\Entity\Item;
use App\Domain\Entity\Line;
use App\Infrastructure\Entity\ShoppingCart;
use App\Infrastructure\Entity\ShoppingCartItem;
use App\Infrastructure\Entity\ShoppingCartLine;
use Doctrine\Common\Collections\Collection;

final class ShoppingCartMapper
{
    public function map(ShoppingCart $entity): Cart
    {
        $lines = $this->mapLines($entity->lines);
        return new Cart($lines);
    }

    /**
     * @param Collection<ShoppingCartLine> $lines
     * @return Line[]
     */
    private function mapLines(Collection $lines): array
    {
        return $lines->map(function (ShoppingCartLine $line) {
            $items = $this->mapItems($line->items);

            return new Line($items);
        })->toArray();
    }

    /**
     * @param Collection<ShoppingCartItem> $lines
     * @return Item[]
     */
    private function mapItems(Collection $lines): array
    {
        return $lines->map(static function (ShoppingCartItem $item) {
            return new Item(
              $item->shoppingcartitemid,
              $item->quantity,
              $item->unitprice,
              $item->productname,
              $item->productclass
            );
        })->toArray();
    }
}
