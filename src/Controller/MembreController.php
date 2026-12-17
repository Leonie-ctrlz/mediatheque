<?php

declare(strict_types=1);

namespace Mediatheque\Controller;

use Mediatheque\Core\{View, Flash, Response};
use Mediatheque\Repository\{MembreRepository, EmpruntRepository};
use Mediatheque\Model\Membre;
use Mediatheque\Exception\DonneesInvalidesException;

class MembreController
{
    public function __construct(
        private MembreRepository $membres,
        private EmpruntRepository $emprunts
    ) {}

    public function liste(): string
    {
        return View::render('membres/liste', [
            'titre'   => 'Adhérents',
            'membres' => $this->membres->tous()
        ]);
    }

    public function nouveau(): string
    {
        return $this->formulaire([], []);
    }

    public function inscrire(): string
    {
        $valeurs = [
            'nom' => trim($_POST['nom'] ?? ''),
            'email' => trim($_POST['email'] ?? '')
        ];

        $erreurs = $this->valider($valeurs);

        if ($erreurs !== []) {
            return $this->formulaire($valeurs, $erreurs, 422);
        }

        try {
            $membre = $this->membres->enregistrer(
                new Membre($valeurs['nom'], $valeurs['email'])
            );
        } catch (DonneesInvalidesException $e) {
            return $this->formulaire($valeurs, ['general' => $e->getMessage()], 422);
        }

        Flash::succes('Adhérent inscrit. Numéro de carte : ' . $membre->getNumeroCarte() . ".");
        return Response::redirect('/membres/' . $membre->getId());
    }

    public function fiche(int $id): string
    {
        $membre = $this->membres->trouver($id);

        if ($membre === null) {
            return $this->introuvable();
        }

        return View::render('membres/fiche', [
            'titre' => $membre->getNom(),
            'membre' => $membre,
            'emprunts' => $this->emprunts->parMembre($membre)
        ]);
    }

    private function valider(array $valeurs): array
    {
        $erreurs = [];
        $nom = $valeurs['nom'];
        $email = $valeurs['email'];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom est obligatoire';
        } elseif (mb_strlen($nom) > 20) {
            $erreurs['nom'] = 'Le nom ne doit pas dépasser 20 caractères.';
        }

        if ($email === '') {
            $erreurs['email'] = "L'email est obligatoire";
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = "Ce courriel n'est pas valide.";
        }

        return $erreurs;
    }

    private function formulaire(array $valeurs, array $erreurs, int $code = 200): string
    {
        http_response_code($code);
        return View::render('membres/formulaire', [
            'titre' => 'Inscrire un adhérent',
            'valeurs' => $valeurs,
            'erreurs' => $erreurs
        ]);
    }

    private function introuvable(): string
    {
        http_response_code(404);
        return View::render('erreur/404', ['titre' => 'Page introuvable']);
    }
}
