<?php

declare(strict_types=1);

namespace Mediatheque\Controller;

use Mediatheque\Core\{View, Flash, Response};
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Repository\DocumentRepository;
use Mediatheque\Model\Document;

class DocumentController
{
    public function __construct(private DocumentRepository $documents) {}

    public function nouveau(): string
    {
        return View::render('documents/formulaire', [
            'titre'   => 'Nouveau document',
            'valeurs' => [],
            'erreurs' => []
        ]);
    }

    public function creer(): string
    {
        $valeurs = $this->lireFormulaire();
        $erreurs = $this->valider($valeurs);

        if ($erreurs !== []) {
            http_response_code(422);
            return View::render('documents/formulaire', [
                'titre'   => 'Nouveau document',
                'valeurs' => $valeurs,
                'erreurs' => $erreurs
            ]);
        }

        try {
            $document = $this->documents->enregistrer($this->construire($valeurs));
        } catch (DonneesInvalidesException $e) {
            http_response_code(422);
            return View::render('documents/formulaire', [
                'titre'   => 'Nouveau document',
                'valeurs' => $valeurs,
                'erreurs' => ['general' => $e->getMessage()]
            ]);
        }

        Flash::succes('Document enregistré.');
        return Response::redirect('/catalogue/' . $document->getId());
    }

    private function lireFormulaire(): array
    {
        $valeurs = [];
        foreach (['type', 'titre', 'createur', 'isbn', 'duree_minutes', 'numero'] as $champ) {
            $valeurs[$champ] = trim($_POST[$champ] ?? '');
        }
        return $valeurs;
    }

    private function valider(array $valeurs): array
    {
        $type = $valeurs['type'];
        $erreurs = [];
        if (!in_array($type, ['livre', 'livre_numerique', 'dvd', 'magazine'], true)) {
            $erreurs['type'] = 'Choississez un type de document.';
        }
        if ($valeurs['titre'] === '') {
            $erreurs['titre'] = 'Le titre est obligatoire';
        }
        if ($type === 'dvd' && $valeurs['createur'] === '') {
            $erreurs['createur'] = 'Le réalisateur est obligatoire pour un DVD.';
        }
        if (in_array($type, ['livre', 'livre_numerique'], true)  && $valeurs['createur'] ===  '') {
            $erreurs['createur'] = "L'auteur est obligatoire pour un livre.";
        }
        if ($type === 'dvd' && !ctype_digit($valeurs['duree_minutes'])) {
            $erreurs['duree_minutes'] = 'La durée doit être un nombre de minutes.';
        }
        if (in_array($type, ['livre', 'livre_numerique'], true) && $valeurs['isbn'] === '') {
            $erreurs['isbn'] = "L'isbn est obligatoire pour un livre.";
        }
        if ($type === 'magazine' && !ctype_digit($valeurs['numero'])) {
            $erreurs['numero'] = 'Le numéro est obligatoire pour un magazine.';
        }
        return $erreurs;
    }

    private function construire(array $valeurs): Document
    {
        return Document::depuisTableau($valeurs);
    }
}
