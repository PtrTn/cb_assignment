<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Dto\ItemDto;
use InvalidArgumentException;

final class Item
{
    /** @var string */
    public const TYPE_PHYSICAL = 'physical';

    /** @var string */
    public const TYPE_INSURANCE = 'insurance';

    /** @var string */
    public const TYPE_SERVICE = 'service';

    /** @var int */
    private $id;

    /** @var int */
    private $quantity;

    /** @var int */
    private $price;

    /** @var string */
    private $productName;

    /** @var string */
    private $type;

    public function __construct(int $id, int $quantity, int $price, string $productName, string $type)
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('An item should at least be one');
        }
        if ($price < 0) {
            throw new InvalidArgumentException('An item can not have prices below zero');
        }

        $this->id = $id;
        $this->quantity = $quantity;
        $this->price = $price;
        $this->productName = $productName;
        $this->type = $type;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getSubtotal(): int
    {
        return $this->quantity * $this->price;
    }

    public function toDto(): ItemDto
    {
        $dto = new ItemDto;
        $dto->id = $this->getId();
        $dto->quantity = $this->getQuantity();
        $dto->price = $this->getPrice();
        $dto->productName = $this->getProductName();
        $dto->type = $this->getType();
        $dto->subtotal = $this->getSubtotal();

        return $dto;
    }
}
