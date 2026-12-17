<?php
// app/models/produit.php

// Tous les produits
function tous_les_produits() {
    return Flight::db()->query('SELECT * FROM produit ORDER BY id')->fetchAll();
}

// Les produits d'une catégorie
function produits_par_categorie($idCategorie) {
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $requete->execute([$idCategorie]);
    return $requete->fetchAll();
}

// Les produits les plus récents d'une catégorie (pour les nouveautés de l'accueil)
function derniers_produits($idCategorie, $limite) {
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $requete->bindValue(1, $idCategorie);
    $requete->bindValue(2, (int) $limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}