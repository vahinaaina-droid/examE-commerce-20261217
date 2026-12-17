<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);

// Page d'accueil
Flight::route('GET /', function () {
    Flight::render('layout', [
        'title' => 'Hexashop - Atelier éditorial',
        'header' => 'partials/header',
        'contenu' => 'acceuil',
        'footer' => 'partials/footer'
    ]);
});

// Page de tous les produits 
Flight::route('GET /produits', function () {
    Flight::render('layout', [
        'title' => 'Hexashop - Produits',
        'header' => 'partials/header',
        'contenu' => 'produits',
        'footer' => 'partials/footer'
    ]);
});

// Fiche produit 
Flight::route('GET /produit/@id:[0-9]+', function ($id) {
    Flight::render('layout', [
        'title' => 'Hexashop - Fiche produit',
        'header' => 'partials/header',
        'contenu' => 'fiche',
        'id' => $id,
        'footer' => 'partials/footer'
    ]);
});

Flight::start();
