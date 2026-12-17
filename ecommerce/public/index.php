<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/ProduitModel.php';
use app\models\ProduitModel;
require __DIR__ . '/../app/models/Categorie.php';
use app\models\Categorie;

$pdo = new PDO('sqlite:' . __DIR__ . '/../data/shop.db');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function
($pdo) {
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

Flight::set('db', $pdo);

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);
$modelCat = new Categorie(Flight::db());
Flight::render('partials/header', ['categories' => $modelCat->liste_categories()], 'header');
Flight::render('partials/footer', [], 'footer');

// Page d'accueil
Flight::route('GET /', function () {
    $produitModel = new ProduitModel(Flight::db());
    $listeProduit = $produitModel->getProduits();
    $modelCat = new Categorie(Flight::db());
    $produitFemme = $produitModel->getProduitsCategorie(1);
    $produitHomme = $produitModel->getProduitsCategorie(2);
    $produitEnfant = $produitModel->getProduitsCategorie(3);
    Flight::render('home', ['listeProduit' => $listeProduit, 'categories' => $modelCat -> liste_categories(), 'catFemme' => $produitFemme, 'catHomme' => $produitHomme, 'catEnfant' => $produitEnfant], 'contenu');
    Flight::render('layout', [
        'title' => 'Hexashop - Atelier éditorial'
    ]);
});
Flight::route('GET /', function () {
    page('home', [
        'title' => 'Hexashop - Atelier éditorial'
    ]);
});

// Page de tous les produits 
Flight::route('GET /produits', function () {
    $produitModel = new ProduitModel(Flight::get('db'));
    $listeProduits = $produitModel->getProduits();
    $modelCat = new Categorie(Flight::db());
    Flight::render('layout', ['title' => 'Hexashop - Produits','contenu' => Flight::view()->fetch('produits', ['listeProduits' => $listeProduits, 'categories' => $modelCat -> liste_categories()])]);
});

// Fiche produit
Flight::route('GET /produit/@id:[0-9]+', function ($id) {
    $model = new ProduitModel(Flight::db());

    $produit = $model->getSingleProduit($id);
    $autreProduit = $model->getProduits();

    Flight::render('fiche', [
        'produit' => $produit,
        'autreProduit' => $autreProduit
    ], 'contenu');

    Flight::render('layout', [
        'title' => 'Hexashop - Fiche produit'
    ]);
});


// Fiche categorie
Flight::route('GET /categorie/@id_categorie:[0-9]+', function ($id_categorie) {
    $produitModel = new ProduitModel(Flight::get('db'));
    $listeProduits = $produitModel->getProduitsCategorie($id_categorie);
    $modelCat = new Categorie(Flight::db());
    Flight::render('layout', ['title' => 'Hexashop - Produits','contenu' => Flight::view()->fetch('produits', ['listeProduits' => $listeProduits, 'categories' => $modelCat -> liste_categories()])]);
});


// pour categories
function page($vue, $data = [])
{
    $categorieModel = new Categorie(Flight::get('db'));
    $categories = $categorieModel->liste_categories();
    $data['categories'] = $categories;
    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $data, 'contenu');
    Flight::render('layout', [
        'title' => $data['title']
    ]);
}
Flight::start();
