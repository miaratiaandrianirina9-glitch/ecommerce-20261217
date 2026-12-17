<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Fonction de rendu commune à toutes les pages
function page($vue, $donnees) {
    Flight::render('partials/header', ['categories' => []], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

// La route de l'accueil
Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::start();