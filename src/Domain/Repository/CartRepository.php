<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Cart;

interface CartRepository
{
    public function find($id, $lockMode = null, $lockVersion = null): ?Cart;
}
