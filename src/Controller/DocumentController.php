<?php

declare(strict_types=1);

namespace Mediatheque\Controller;

use Mediatheque\Core\{View, Flash, Response};
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Repository\DocumentRepository;
use Mediatheque\Model\{Document, Livre, LivreNumerique, Dvd, Magazine};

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
            $erreurs['type'] = 'Choisissez un type de document.';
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

    public function modifier(int $id): string
    {
        $document = $this->documents->trouver($id);
        if ($document === null) {
            return $this->introuvable();
        }
        return View::render('documents/formulaire', [
            'titre'   => 'Modifier : ' . $document->getTitre(),
            'action'  => '/documents/' . $id . '/modifier',
            'valeurs' => $this->valeursDe($document),
            'erreurs' => [],
        ]);
    }

    public function enregistrerModification(int $id): string
    {
        $document = $this->documents->trouver($id);
        if ($document === null) {
            return $this->introuvable();
        }

        $valeurs = $this->lireFormulaire();
        $valeurs['type'] = $this->valeursDe($document)['type'];   // le type ne change jamais
        $erreurs = $this->valider($valeurs);

        if ($erreurs === []) {
            try {
                $modifie = $this->construire($valeurs + [
                    'id'        => $id,
                    'reference' => $document->getReference(),
                    'statut'    => $document->getStatut()->value,
                ]);
                $this->documents->mettreAJour($modifie);
                Flash::succes('Document modifié.');
                return Response::redirect('/catalogue/' . $id);
            } catch (DonneesInvalidesException $e) {
                $erreurs['general'] = $e->getMessage();
            }
        }

        http_response_code(422);
        return View::render('documents/formulaire', [
            'titre'   => 'Modifier : ' . $document->getTitre(),
            'action'  => '/documents/' . $id . '/modifier',
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ]);
    }

    private function valeursDe(Document $document): array
    {
        return [
            'type' => match (true) {
                $document instanceof LivreNumerique => 'livre_numerique',
                $document instanceof Livre          => 'livre',
                $document instanceof Dvd            => 'dvd',
                $document instanceof Magazine       => 'magazine',
                default => throw new \LogicException('Type de document inconnu'),
            },
            'titre'         => $document->getTitre(),
            'createur'      => $document instanceof Magazine ? '' : $document->createur(),
            'isbn'          => $document instanceof Livre ? $document->getIsbn() : '',
            'duree_minutes' => $document instanceof Dvd ? (string) $document->getDureeMinutes() : '',
            'numero'        => $document instanceof Magazine ? (string) $document->getNumero() : '',
        ];
    }

    private function introuvable(): string
    {
        http_response_code(404);
        return View::render('erreur/404', ['titre' => 'Page introuvable']);
    }

    public function supprimer(int $id): string
    {
        $document = $this->documents->trouver($id);
        if ($document === null) {
            return $this->introuvable();
        }

        try {
            $this->documents->supprimer($id);
        } catch (DonneesInvalidesException $e) {
            Flash::erreur($e->getMessage());

            return Response::redirect('/catalogue/' . $id);
        }

        Flash::succes('Document « ' . $document->getTitre() . ' » supprimé.');
        return Response::redirect('/catalogue');
    }
}
