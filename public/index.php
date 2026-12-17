<?php
require __DIR__ . '/../vendor/autoload.php';

// Connexion SQLite partagée
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/app.sqlite'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
require __DIR__ . '/../app/models/UserModel.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// acceuil
Flight::route('GET /', function () {
    $etudiants = Flight::db()->query('SELECT * FROM etudiant ORDER BY id')->fetchAll();
    Flight::render('liste', ['etudiants' => $etudiants]);
});

Flight::set('flight.debug', true);
Flight::set('flight.log-errors', true);
Flight::start();