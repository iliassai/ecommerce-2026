<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CategoryController extends AbstractController
{
    #[Route('/categories', name: 'app_browse_categories')]
    public function browse(): Response
    {
        return $this->render('category/browse.html.twig');
    }

    #[Route('/category/{slug}', name: 'app_category_products')]
    public function products(string $slug): Response
    {
        return $this->render('category/products.html.twig', [
            'slug' => $slug,
        ]);
    }
}
