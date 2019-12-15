<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ShoppingCartRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ShoppingCartController extends AbstractController
{
    /** @var ShoppingCartRepository */
    private $repository;

    public function __construct(ShoppingCartRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(Request $request): Response
    {
        $id = $request->query->getInt('cartid', 1);
        $cart = $this->repository->getShoppingCart($id);

        return $this->render('cart.html.twig', ['cart' => $cart]);
    }
}
