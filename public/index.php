<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Controller\CatalogueController;
use Mediatheque\Core\Router;
use Mediatheque\Core\View;
use Mediatheque\Core\Database;
use Mediatheque\Repository\PdoDocumentRepository;


try {
    $catalogue = new CatalogueController(new PdoDocumentRepository(Database::connexion()));

    $routeur = new Router();

    $routeur->ajouter('GET', '/', function (): string {
        header('Location: /catalogue');
        return '';
    });

    $routeur->ajouter('GET', '/catalogue', fn() => $catalogue->liste());
    $routeur->ajouter('GET', '/catalogue/{id}', fn(int $id) => $catalogue->fiche($id));

    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    echo $routeur->repartir($_SERVER['REQUEST_METHOD'], $chemin);
} catch (Throwable $erreur) {
    error_log($erreur->getMessage());
    http_response_code(500);
    echo View::render('erreur/500', ['titre' => 'Erreur']);
}
