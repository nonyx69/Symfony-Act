<?php

namespace App\Controller;

use App\Entity\Product;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StoreController extends AbstractController
{
    
    #[Route('/api/store/product', name: 'app_store', methods: "GET")]
    public function index(): Response
    {

        $product = new Product();

        $product->setId(id: 1);
        $product->setName(name: "iPhone 15");
        $product->setPrice(price: 999.99);

        $data = [

        "nom du produit"=> $product->getName(),

        ];

        return $this->json($data);

    }



}
