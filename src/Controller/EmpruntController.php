<?php

declare(strict_types=1);

namespace Mediatheque\Controller;

use DateTimeImmutable;
use Mediatheque\Core\{View, Flash, Response};
use Mediatheque\Model\Emprunt;
use Mediatheque\Exception\MediathequeException;
use Mediatheque\Repository\{EmpruntRepository, DocumentRepository, MembreRepository};
use Mediatheque\Service\Bibliotheque;

class EmpruntController
{
    public function __construct(
        private EmpruntRepository $emprunts,
        private DocumentRepository $documents,
        private MembreRepository $membres,
        private Bibliotheque $bibliotheque,
    ) {}

    public function retards(): string
    {
        $aujourdhui = new DateTimeImmutable('today');

        return View::render('emprunts/retards', [
            'titre' => 'Emprunts en retard',
            'retards' => $this->emprunts->enRetard($aujourdhui),
            'aujourdhui' => $aujourdhui,
        ]);
    }

    public function emprunter(): string
    {
        //.1 Recevoir
        $document = $this->documents->trouver((int) ($_POST['document_id'] ?? 0));
        if ($document === null) {
            Flash::erreur('Document introuvable');
            return Response::redirect('/catalogue');
        }

        $membre = $this->membres->trouverParCarte(trim($_POST['numero_carte'] ?? ''));
        if ($membre === null) {
            Flash::erreur('Adhérent introuvable');
            return Response::redirect('/catalogue/' . $document->getId());
        }

        //.2 Transmettre et traduire
        try {
            $emprunt = $this->bibliotheque->emprunter($membre, $document, new DateTimeImmutable('today'));
            Flash::succes('Emprunt enregistré. À rendre le '
                . $emprunt->getDateRetourPrevue()->format('d/m/Y') . '.');
        } catch (MediathequeException $e) {
            Flash::erreur($e->getMessage());
        }

        return Response::redirect('/catalogue/' . $document->getId());
    }

    public function rendre(int $id): string
    {
        $emprunt = $this->emprunts->trouver($id);
        if ($emprunt === null) {
            http_response_code(404);
            return View::render('erreur/404', ['titre' => 'Page introuvable']);
        }

        $this->enregistrerRetour($emprunt);
        return Response::redirect('/membres/' . $emprunt->getMembre()->getId());
    }

    public function rendreDocument(int $documentId): string
    {
        $document = $this->documents->trouver($documentId);
        if ($document === null) {
            http_response_code(404);
            return View::render('erreur/404', ['titre' => 'Page introuvable']);
        }

        $emprunt = $this->emprunts->enCoursPourDocument($document);
        if ($emprunt === null) {
            Flash::erreur("Ce document n'a pas d'emprunt en cours.");
        } else {
            $this->enregistrerRetour($emprunt);
        }

        return Response::redirect('/catalogue/' . $documentId);
    }

    private function enregistrerRetour(Emprunt $emprunt): void
    {
        try {
            $this->bibliotheque->rendre($emprunt, new DateTimeImmutable('today'));
            Flash::succes('Retour enregistré : « ' . $emprunt->getDocument()->getTitre() . ' ».');
        } catch (MediathequeException $e) {
            Flash::erreur($e->getMessage());
        }
    }
}
