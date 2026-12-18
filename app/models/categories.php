<?php

    function liste_categories(){
        $db = Flight::db();
        $requete = $db->query('SELECT * FROM categorie');
        return $requete->fetchAll();
    }