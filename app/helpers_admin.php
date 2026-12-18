<?php
function page($vue, $donnees = [], $titre = 'Hexashop')
{
    // La liste des catégories sera branchée à la partie 3
    $categories = [];

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('admin/layout', ['titre' => $titre]);
}