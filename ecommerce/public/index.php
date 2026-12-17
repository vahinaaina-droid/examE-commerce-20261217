<?php
require __DIR__ . '/../vendor/autoload.php';
use app\models\ProduitModel;

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);

Flight::render('partials/header', ['categories' => $cats], 'header');
Flight::render('partials/footer', [], 'footer');

// Page d'accueil
Flight::route('GET /', function () {
    Flight::render('home', [], 'contenu');
    Flight::render('layout', [
        'title' => 'Hexashop - Atelier éditorial'
    ]);
});

// Page de tous les produits 
Flight::route('GET /produits', function () {
    Flight::render('produits', ['listeProduits' => ProduitModel::class, 'getProduits'], 'contenu');
    Flight::render('layout', [
        'title' => 'Hexashop - Produits'
    ]);
});

// Fiche produit 
Flight::route('GET /produit/@id:[0-9]+', function ($id) {
    $model = new ProduitModel(Flight::db());
    $produit = $model->getSingleProduit($id);

    Flight::render('fiche', ['produit'=> $produit], 'contenu');
    Flight::render('layout', [
        'title' => 'Hexashop - Fiche produit'
    ]);
});

Flight::start();
