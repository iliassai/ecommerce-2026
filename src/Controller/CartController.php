<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Cart\CartInterface;
use App\DTO\CartItem;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartController extends AbstractController
{
    private const CART_ID = 'cart';

    public function __construct(
        #[Autowire(service: 'App\Cart\SessionCart')]
        private readonly CartInterface $cartStrategy,
        private readonly CartHandler $cartHandler,
    ) {}

    #[Route('/cart', name: 'app_cart')]
    public function index(): Response
    {
        $cart = $this->cartStrategy->getCart(self::CART_ID);

        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function add(int $id, Request $request, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        $quantity = max(1, (int) $request->request->get('quantity', 1));
        $cart = $this->cartStrategy->getCart(self::CART_ID);
        $item = new CartItem($product, $quantity, $product->getSellPrice());

        $this->cartHandler->handle($item, $cart, $this->cartStrategy);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function remove(int $id, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        $cart = $this->cartStrategy->getCart(self::CART_ID);
        $item = new CartItem($product, 0, $product->getSellPrice());

        $this->cartStrategy->remove($item, $cart);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(): Response
    {
        $this->cartStrategy->clearCart(self::CART_ID);

        return $this->redirectToRoute('app_cart');
    }
}
