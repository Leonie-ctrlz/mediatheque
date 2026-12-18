<?php

declare(strict_types=1);

date_default_timezone_set('Europe/Paris');

session_start();

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Controller\{CatalogueController, DocumentController, EmpruntController, MembreController};
use Mediatheque\Core\{Router, View, Database};
use Mediatheque\Repository\{PdoDocumentRepository, PdoEmpruntRepository, PdoMembreRepository};
use Mediatheque\Service\Bibliotheque;


try {
    $pdo          = Database::connexion();
    $documents    = new PdoDocumentRepository($pdo);
    $catalogue    = new CatalogueController($documents);
    $documentCtrl = new DocumentController($documents);
    $membres      = new PdoMembreRepository($pdo);
    $emprunts     = new PdoEmpruntRepository($pdo, $documents, $membres);
    $membreCtrl   = new MembreController($membres, $emprunts);
    $bibliotheque = new Bibliotheque($emprunts);
    $empruntCtrl  = new EmpruntController($emprunts, $documents, $membres, $bibliotheque);

    $routeur = new Router();

    $routeur->ajouter('GET', '/', function (): string {
        header('Location: /catalogue');
        return '';
    });

    $routeur->ajouter('GET', '/catalogue', fn() => $catalogue->liste());
    $routeur->ajouter('GET', '/catalogue/{id}', fn(int $id) => $catalogue->fiche($id));
    $routeur->ajouter('GET', '/documents/nouveau', fn() => $documentCtrl->nouveau());
    $routeur->ajouter('POST', '/documents/nouveau', fn() => $documentCtrl->creer());
    $routeur->ajouter('GET', '/documents/{id}/modifier', fn(int $id) => $documentCtrl->modifier($id));
    $routeur->ajouter('POST', '/documents/{id}/modifier', fn(int $id) => $documentCtrl->enregistrerModification($id));
    $routeur->ajouter('POST', '/documents/{id}/supprimer', fn(int $id) => $documentCtrl->supprimer($id));
    $routeur->ajouter('GET', '/emprunts/retards', fn() => $empruntCtrl->retards());
    $routeur->ajouter('GET', '/membres', fn() => $membreCtrl->liste());
    $routeur->ajouter('GET', '/membres/nouveau', fn() => $membreCtrl->nouveau());
    $routeur->ajouter('POST', '/membres/nouveau', fn() => $membreCtrl->inscrire());
    $routeur->ajouter('GET', '/membres/{id}', fn(int $id) => $membreCtrl->fiche($id));
    $routeur->ajouter('POST', '/emprunts/nouveau', fn() => $empruntCtrl->emprunter());
    $routeur->ajouter('POST', '/emprunts/{id}/retour', fn(int $id) => $empruntCtrl->rendre($id));
    $routeur->ajouter('POST', '/documents/{id}/retour', fn(int $id) => $empruntCtrl->rendreDocument($id));


    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    echo $routeur->repartir($_SERVER['REQUEST_METHOD'], $chemin);
} catch (Throwable $erreur) {
    error_log($erreur->getMessage());
    http_response_code(500);
    echo View::render('erreur/500', ['titre' => 'Erreur']);
}
