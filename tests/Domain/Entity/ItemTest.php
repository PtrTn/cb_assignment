<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\Item;
use App\Infrastructure\Entity\ShoppingCartItem;
use InvalidArgumentException;
use Iterator;
use PHPUnit\Framework\TestCase;

final class ItemTest extends TestCase
{
    /**
     * @test
     * @dataProvider getSubtotalTestCases
     */
    public function shouldCalculateTotal(int $quantity, int $price, int $expectedSubtotal): void
    {
        $item = new Item(1, $quantity, $price, 'Charger', ShoppingCartItem::PRODUCTCLASS_PHYSICAL);

        $this->assertEquals($expectedSubtotal, $item->getSubtotal());
    }

    /**
     * @test
     */
    public function shouldNotAllowQuantitiesBelowOne(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('An item should at least be one');

        new Item(1, 0, 500, 'Charger', ShoppingCartItem::PRODUCTCLASS_PHYSICAL);
    }

    /**
     * @test
     */
    public function shouldNotAllowPriceBelowZero(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('An item can not have prices below zero');

        new Item(1, 1, -5, 'Charger', ShoppingCartItem::PRODUCTCLASS_PHYSICAL);
    }

    public function getSubtotalTestCases(): Iterator
    {
        yield 'A single item' => ['quantity' => 1, 'price' => 10, 'expectedSubtotal' => 10];
        yield 'Multiple items' => ['quantity' => 2, 'price' => 15, 'expectedSubtotal' => 30];
        yield 'Free items' => ['quantity' => 2, 'price' => 0, 'expectedSubtotal' => 0];
    }
}
