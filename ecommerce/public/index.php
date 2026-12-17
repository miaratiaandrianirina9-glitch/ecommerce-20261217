<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Fonctions d'accès à la base
require __DIR__ . '/../app/models/categorie.php';

// Fonction de rendu commune à toutes les pages
function page($vue, $donnees) {
    // Le menu, l'accueil et le footer ont toujours besoin des catégories
    $donnees['categories'] = liste_categories();

    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

// La route de l'accueil
Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::start();