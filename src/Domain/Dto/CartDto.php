<?php

declare(strict_types=1);

namespace App\Domain\Dto;

final class CartDto
{
    /** @var LineDto[] */
    public $lines;

    /** @var int */
    public $total;
}
