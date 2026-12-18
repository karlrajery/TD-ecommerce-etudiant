<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categories.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/helpers_admin.php';
require __DIR__ . '/../app/routes_admin_produits.php';
require __DIR__ . '/../app/routes_admin_categories.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::route('/', function () {
    page('home', [], 'Accueil');
});
    

Flight::start();