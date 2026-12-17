<?php
// Crée la base SQLite et quelques données : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/produit.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS produit');
$pdo->exec('CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    image1 TEXT,
    image2 TEXT,
    image3 TEXT,
    categorie TEXT NOT NULL,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    descriptionProduit TEXT NOT NULL,
    quantite INTEGER NOT NULL
)');
$st = $pdo->prepare(
    'INSERT INTO produit
    (image1, image2, image3,categorie, nom, prix, descriptionProduit, quantite)
    VALUES (?, ?, ?, ?, ?, ?, ? , ?)'
);
foreach ([
    [
        'public/assets/images/men-02.jpg',
        'public/assets/images/single-product-01.jpg',
        'public/assets/images/single-product-02.jpg',
        'Hommes',
        'Air Force 1 X',
        90.00,
        'Une basket basse blanche, un contrepoint noir au talon et à la semelle. Simple à porter, facile à associer.',
        1
    ],
    [
        'public/assets/images/men-02.jpg',
        'public/assets/images/single-product-01.jpg',
        'public/assets/images/single-product-02.jpg',
        'Hommes',
        'Air Force 1 X',
        90.00,
        'Une basket basse blanche, un contrepoint noir au talon et à la semelle. Simple à porter, facile à associer.',
        1
    ],
] as $row) {
    $st->execute($row);
}