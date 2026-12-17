<?php

declare(strict_types=1);

// Chargement automatique des classes
require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;
use Mediatheque\Exception\{MediathequeException, MembreInconnuException, DocumentIndisponibleException};
use Mediatheque\Repository\{PdoDocumentRepository, PdoMembreRepository, PdoEmpruntRepository};
use Mediatheque\Model\{Document, Emprunt, LivreNumerique, Membre};

$pdo       = Database::connexion();
$documents = new PdoDocumentRepository($pdo);
$membres   = new PdoMembreRepository($pdo);
$emprunts  = new PdoEmpruntRepository($pdo, $documents, $membres);

// Tout le test se fait dans une transaction annulée à la fin :
// la base de développement reste exactement comme avant.
$pdo->beginTransaction();

try {
    $le = new DateTimeImmutable('2026-03-03');

    // --- Cas 1 : un emprunt valide est enregistré et reçoit un id ---
    $awa = $membres->trouver(1);

    // Deux documents disponibles : enregistrer() passe le statut à « emprunte »,
    // le cas 2 a donc besoin d'un autre document que celui du cas 1.
    $disponibles = array_values(array_filter(
        $documents->tous(),
        fn (Document $d) => $d->estDisponible() && !$d instanceof LivreNumerique
    ));
    $document  = $disponibles[0];
    $document2 = $disponibles[1];

    $emprunt = $emprunts->enregistrer(new Emprunt($document, $awa, $le));
    echo 'Cas 1 : emprunt enregistré avec l\'id ' . $emprunt->getId()
        . ' (' . $document->getTitre() . ' par ' . $awa->getNom()
        . ', retour prévu le ' . $emprunt->getDateRetourPrevue()->format('d/m/Y') . ')' . PHP_EOL;

    // Vérification directe en base : la ligne existe-t-elle ?
    $st = $pdo->prepare('SELECT * FROM emprunts WHERE id = :id');
    $st->execute([':id' => $emprunt->getId()]);
    $ligne = $st->fetch();
    echo $ligne && $ligne['rendu_le'] === null
        ? '        ligne trouvée en base, rendu_le vide' . PHP_EOL
        : '        PROBLÈME : ligne absente ou incorrecte !' . PHP_EOL;

    // --- Cas 2 : un membre qui n'existe pas en base ---
    $fantome = Membre::depuisTableau([
        'id'           => 999999,
        'nom'          => 'Fantôme',
        'email'        => 'fantome@exemple.test',
        'numero_carte' => 'MQV-0000-00000',
    ]);
    try {
        $emprunts->enregistrer(new Emprunt($document2, $fantome, $le));
        echo 'Cas 2 : PROBLÈME, le membre inconnu a été accepté !' . PHP_EOL;
    } catch (MembreInconnuException $e) {
        echo 'Cas 2 : refusé : ' . $e->getMessage() . PHP_EOL;
    }

    // --- Cas 3 : un document qui n'existe pas en base ---
    // L'UPDATE conditionnel ne trouve aucune ligne : « Déjà emprunté. »
    // (même classe d'exception que pour un document réellement emprunté)
    $documentFantome = Document::depuisTableau([
        'id'        => 999999,
        'type'      => 'livre',
        'reference' => 'LIV-999999',
        'titre'     => 'Livre fantôme',
        'createur'  => 'Personne',
        'isbn'      => '0000000000000',
        'statut'    => 'disponible',
    ]);
    try {
        $emprunts->enregistrer(new Emprunt($documentFantome, $awa, $le));
        echo 'Cas 3 : PROBLÈME, le document inconnu a été accepté !' . PHP_EOL;
    } catch (DocumentIndisponibleException $e) {
        echo 'Cas 3 : refusé : ' . $e->getMessage() . PHP_EOL;
    }

    // --- Cas 4 : un document jamais enregistré (sans id) ---
    $sansId = new Emprunt(Document::depuisTableau([
        'type' => 'livre', 'titre' => 'Pas en base', 'createur' => 'X', 'isbn' => '0000000000000',
    ]), $awa, $le);
    try {
        $emprunts->enregistrer($sansId);
        echo 'Cas 4 : PROBLÈME, un document sans id a été accepté !' . PHP_EOL;
    } catch (LogicException $e) {
        echo 'Cas 4 : refusé : ' . $e->getMessage() . PHP_EOL;
    }

    // --- Cas 5 : enCours() contient l'emprunt du cas 1 ---
    $enCours = $emprunts->enCours();
    $ids     = array_map(fn (Emprunt $e) => $e->getId(), $enCours);
    echo 'Cas 5 : ' . count($enCours) . ' emprunt(s) en cours, '
        . (in_array($emprunt->getId(), $ids, true)
            ? 'dont celui du cas 1'
            : 'PROBLÈME : celui du cas 1 est absent !') . PHP_EOL;

    // --- Cas 6 : parMembre() renvoie les emprunts en cours d'Awa ---
    $empruntsAwa = $emprunts->parMembre($awa);
    echo 'Cas 6 : ' . count($empruntsAwa) . ' emprunt(s) en cours pour ' . $awa->getNom() . ' :' . PHP_EOL;
    foreach ($empruntsAwa as $e) {
        echo '        - ' . $e->getDocument()->getTitre()
            . ' (à rendre le ' . $e->getDateRetourPrevue()->format('d/m/Y') . ')' . PHP_EOL;
    }
    $idsAwa = array_map(fn (Emprunt $e) => $e->getId(), $empruntsAwa);
    if (!in_array($emprunt->getId(), $idsAwa, true)) {
        echo '        PROBLÈME : l\'emprunt du cas 1 est absent !' . PHP_EOL;
    }

    // --- Cas 7 : enregistrer() d'un emprunt clôturé enregistre le retour ---
    $emprunt->cloturer(new DateTimeImmutable('2026-03-10'));
    $emprunts->enregistrer($emprunt);

    $st = $pdo->prepare(
        'SELECT e.rendu_le, d.statut FROM emprunts e
         JOIN documents d ON d.id = e.document_id WHERE e.id = :id'
    );
    $st->execute([':id' => $emprunt->getId()]);
    $ligne = $st->fetch();
    echo $ligne['rendu_le'] === '2026-03-10' && $ligne['statut'] === 'disponible'
        ? 'Cas 7 : retour enregistré (rendu_le = ' . $ligne['rendu_le'] . ', document disponible)' . PHP_EOL
        : 'Cas 7 : PROBLÈME, retour mal enregistré !' . PHP_EOL;

    // --- Cas 8 : enregistrer deux fois le même retour ---
    try {
        $emprunts->enregistrer($emprunt);
        echo 'Cas 8 : PROBLÈME, le double retour a été accepté !' . PHP_EOL;
    } catch (MediathequeException $e) {
        echo 'Cas 8 : refusé : ' . $e->getMessage() . PHP_EOL;
    }
} finally {
    $pdo->rollBack();
    echo 'Transaction annulée : la base est intacte.' . PHP_EOL;
}
