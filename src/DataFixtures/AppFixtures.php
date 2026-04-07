<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            ['name' => 'Électronique', 'slug' => 'electronics', 'description' => 'Casques, enceintes, gadgets et plus'],
            ['name' => 'Mode', 'slug' => 'fashion', 'description' => 'Vêtements, accessoires et chaussures'],
            ['name' => 'Maison & Jardin', 'slug' => 'home-garden', 'description' => 'Meubles, décoration et outils de jardinage'],
            ['name' => 'Sport & Fitness', 'slug' => 'sports', 'description' => 'Équipement de sport, tapis de yoga et matériel'],
            ['name' => 'Livres', 'slug' => 'books', 'description' => 'Fiction, non-fiction et éducatif'],
        ];

        $products = [
            ['title' => 'Casque sans fil', 'sellPrice' => 79.99, 'description' => "Profitez d'une qualité sonore premium. Réduction de bruit active et 30h d'autonomie.", 'category' => 'electronics'],
            ['title' => 'Enceinte Bluetooth', 'sellPrice' => 59.99, 'description' => "Enceinte portable avec son à 360°, résistante à l'eau et 12h d'autonomie.", 'category' => 'electronics'],
            ['title' => 'Souris sans fil', 'sellPrice' => 29.99, 'description' => 'Souris ergonomique sans fil, compatible Windows et macOS.', 'category' => 'electronics'],
            ['title' => 'Veste en cuir', 'sellPrice' => 149.99, 'description' => 'Veste en cuir véritable, coupe classique, disponible en plusieurs tailles.', 'category' => 'fashion'],
            ['title' => 'Sneakers urbaines', 'sellPrice' => 89.99, 'description' => 'Chaussures de ville tendance, semelle confortable.', 'category' => 'fashion'],
            ['title' => 'Capteur de plante intelligent', 'sellPrice' => 34.99, 'description' => "Surveille l'humidité, la lumière et la température de vos plantes.", 'category' => 'home-garden'],
            ['title' => 'Lampe de bureau LED', 'sellPrice' => 44.99, 'description' => 'Lampe LED réglable avec port USB et trois niveaux de luminosité.', 'category' => 'home-garden'],
            ['title' => 'Tapis de yoga premium', 'sellPrice' => 29.99, 'description' => 'Tapis antidérapant haute densité, idéal pour le yoga et le pilates.', 'category' => 'sports'],
            ['title' => 'Ballon de fitness', 'sellPrice' => 19.99, 'description' => 'Ballon de gym résistant, parfait pour le renforcement musculaire.', 'category' => 'sports'],
            ['title' => 'Guide du développement web', 'sellPrice' => 24.99, 'description' => 'Apprenez HTML, CSS, JavaScript et PHP de zéro à avancé.', 'category' => 'books'],
        ];

        $categoryEntities = [];
        foreach ($categories as $data) {
            $category = new Category();
            $category->setName($data['name']);
            $category->setSlug($data['slug']);
            $category->setDescription($data['description']);
            $manager->persist($category);
            $categoryEntities[$data['slug']] = $category;
        }

        foreach ($products as $data) {
            $product = new Product();
            $product->setTitle($data['title']);
            $product->setSellPrice($data['sellPrice']);
            $product->setDescription($data['description']);
            $product->setCategory($categoryEntities[$data['category']]);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
