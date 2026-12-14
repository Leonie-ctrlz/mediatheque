<?php

declare(strict_types=1);

namespace Mediatheque\Controller;

use Mediatheque\Core\View;
use Mediatheque\Repository\DocumentRepository;

class CatalogueController
{
    private const PAR_PAGE = 20;

    public function __construct(private DocumentRepository $documents)
    {
    }

    public function liste(): string {
        $tous = $this->documents->tous();
        $nbPages = max(1, (int) ceil(count($tous) / self::PAR_PAGE));

        $page = (int) ($_GET['page'] ?? 1);
        $page = max(1, min($page, $nbPages));

        $debut = ($page - 1) * self::PAR_PAGE;

        return View::render('catalogue/liste', [
            'titre' => 'Catalogue',
            'documents' => array_slice($tous, $debut, self::PAR_PAGE, true),
            'page' => $page,
            'nbPages' => $nbPages,
        ]);
    }

    public function fiche(int $id): string {
        $document = $this->documents->trouver($id);

        if ($document === null) {
            http_response_code(404);
            return View::render('erreur/404', ['titre' => 'Page introuvable']);
        }

        return View::render('catalogue/fiche', [
            'titre' => $document->getTitre(),
            'document' => $document,
        ]);
    }
}