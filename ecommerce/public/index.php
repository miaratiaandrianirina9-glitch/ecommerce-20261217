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
require __DIR__ . '/../app/models/produit.php';

// Fonction de rendu commune à toutes les pages
function page($vue, $donnees) {
    // Le menu, l'accueil et le footer ont toujours besoin des catégories
    $donnees['categories'] = liste_categories();

    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

// La route de l'accueil : 3 nouveautés par catégorie
Flight::route('/', function () {
    $nouveautes = [];
    foreach (liste_categories() as $categorie) {
        $nouveautes[$categorie['id']] = derniers_produits($categorie['id'], 3);
    }
    page('home', ['titre' => 'Accueil', 'nouveautes' => $nouveautes]);
});

// Tous les produits
Flight::route('/produits', function () {
    page('produits', [
        'titre'     => 'Produits',
        'menu'      => 'produits',
        'produits'  => tous_les_produits(),
        'active'    => null,
        'categorie' => null
    ]);
});

// Les produits d'une catégorie (même vue que /produits)
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = categorie_par_id($id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    page('produits', [
        'titre'     => $categorie['nom'],
        'menu'      => 'produits',
        'produits'  => produits_par_categorie($id),
        'active'    => (int) $id,
        'categorie' => $categorie
    ]);
});

// La fiche d'un produit
Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    page('fiche', [
        'titre'   => $produit['nom'],
        'menu'    => 'produits',
        'produit' => $produit,
        'autres'  => produits_similaires($id, $produit['categorie_id'], 3)
    ]);
});

Flight::start();