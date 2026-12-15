<?php
// app/helpers.php : fonctions communes

/**
 * Rend une page complète : header + contenu + footer injectés dans le layout.
 */
function page($vue, $donnees = [], $titre = 'Boutique')
{
    Flight::render('partials/header', [], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}
