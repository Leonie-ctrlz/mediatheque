<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Router;
use Mediatheque\Core\View;

$catalogue = new CatalogueController(new DocumentsEnMemoire());

$routeur = new Router();

$routeur->ajouter('GET','/', function (): string {
    header('Location: /catalogue');
    return '';
});

$routeur->ajouter('GET', '/catalogue',
    fn () => View::render('catalogue/liste', ['titre' => 'Catalogue']));
$routeur->ajouter('GET','/catalogue/{id}',
    fn (int $id) => "Ici, la fiche n° $id");

$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

echo $routeur->repartir($_SERVER['REQUEST_METHOD'], $chemin);
