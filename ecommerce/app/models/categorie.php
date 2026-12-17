<?php

// Retourne toutes les catégories (id, nom, description, image), dans l'ordre de leur id
function liste_categories() {
    return Flight::db()->query('SELECT id, nom, description, image FROM categorie ORDER BY id')->fetchAll();
}

// Retourne une catégorie ou false si elle n'existe pas (sert au titre de la page et au 404)
function categorie_par_id($id) {
    $requete = Flight::db()->prepare('SELECT id, nom, description, image FROM categorie WHERE id = ?');
    $requete->execute([$id]);
    return $requete->fetch();
}