<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Domain\Entity\Cart;
use App\Domain\Repository\CartRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ShoppingCartController extends AbstractController
{
    /** @var CartRepository */
    private $repository;

    public function __construct(CartRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(Request $request): Response
    {
        $id = $request->query->getInt('cartid', 1);
        $cart = $this->repository->find($id);

        if ($cart === null) {
            $cart = new Cart([]);
        }

        return $this->render('cart.html.twig', ['cart' => $cart->toDto()]);
    }
}
