<?php
function page_admin($vue, $donnees = [], $titre = 'Backoffice')
{
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('admin/layout', ['titre' => $titre]);
}
