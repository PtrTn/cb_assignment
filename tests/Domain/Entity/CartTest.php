<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\Cart;
use App\Domain\Entity\Item;
use App\Domain\Entity\Line;
use App\Infrastructure\Entity\ShoppingCartItem;
use Iterator;
use PHPUnit\Framework\TestCase;

final class CartTest extends TestCase
{
    /**
     * @test
     * @dataProvider getTotalTestCases
     */
    public function shouldCalculateTotal(array $lines, int $expectedTotal): void
    {
        $item = new Cart($lines);

        $this->assertEquals($expectedTotal, $item->getTotal());
    }

    public function getTotalTestCases(): Iterator
    {
        $item = new Item(1, 1, 10, 'Charger', ShoppingCartItem::PRODUCTCLASS_PHYSICAL);

        $emptyLine = new Line([]);
        $lineWithOneItem = new Line([$item]);
        $lineWithMultipleItems = new Line([$item, $item]);

        yield 'A single item' => ['lines' => [$lineWithOneItem], 'expectedSubtotal' => 10];
        yield 'Multiple items' => ['lines' => [$lineWithMultipleItems], 'expectedSubtotal' => 20];
        yield 'No items' => ['lines' => [$emptyLine], 'expectedSubtotal' => 0];
    }
}
