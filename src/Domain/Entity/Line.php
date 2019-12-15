<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Dto\LineDto;

final class Line
{
    /** @var Item[] */
    private $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @return Item[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function toDto(): LineDto
    {
        $dto = new LineDto;
        $dto->items = array_map(static function (Item $item) {
            return $item->toDto();
        }, $this->getItems());

        return $dto;
    }
}
