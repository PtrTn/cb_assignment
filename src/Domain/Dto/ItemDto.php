<?php

declare(strict_types=1);

namespace App\Domain\Dto;

final class ItemDto
{
    /** @var int */
    public $id;

    /** @var int */
    public $quantity;

    /** @var int */
    public $price;

    /** @var string */
    public $productName;

    /** @var string */
    public $type;

    /** @var int */
    public $subtotal;
}
