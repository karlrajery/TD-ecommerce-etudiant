<?php
namespace app\models;

use Flight;

class produitsModel{
    public function produits_par_categorie($idCategorie) : array{
        return Flight::db()->fetchAll('SELECT * FROM produit WHERE categorie_id = ' + $idCategorie);
    }
}
