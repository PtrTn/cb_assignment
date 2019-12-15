<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Dto\CartDto;

final class Cart
{
    /** @var Line[] */
    private $lines;

    public function __construct(array $lines)
    {
        $this->lines = $lines;
    }

    /**
     * @return Line[]
     */
    public function getLines(): array
    {
        return $this->lines;
    }

    /**
     * @return int
     */
    public function getTotal(): int
    {
        $total = 0;

        foreach ($this->lines as $line) {
            foreach ($line->getItems() as $item) {
                $total += $item->getSubtotal();
            }
        }

        return $total;
    }

    public function toDto(): CartDto
    {
        $dto = new CartDto;
        $dto->lines = array_map(static function (Line $line) {
            return $line->toDto();
        }, $this->getLines());
        $dto->total = $this->getTotal();

        return $dto;
    }
}
