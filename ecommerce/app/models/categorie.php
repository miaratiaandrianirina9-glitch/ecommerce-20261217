<?php
function liste_categories() {
    return Flight::db()->query('SELECT id, nom, description, image FROM categorie ORDER BY id')->fetchAll();
}