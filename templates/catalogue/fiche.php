<h1><?= e($document->getTitre()) ?></h1>

<dl class="fiche">
    <dt>Référence</dt>
    <dd><?= e($document->getReference()) ?></dd>

    <dt>Type</dt>
    <dd><?= e($document->type()) ?></dd>

    <dt>Auteur ou réalisateur</dt>
    <dd><?= e($document->createur()) ?></dd>

    <dt>Durée de prêt</dt>
    <dd><?= $document->dureePret() ?> jours</dd>

    <dt>Statut</dt>
    <dd>
        <span class="pastille <?= $document->estDisponible() ? 'ok' : 'non' ?>">
            <?= e($document->getStatut()->libelle()) ?>
        </span>
    </dd>
</dl>
<p>
    <a href="/documents/<?= $document->getId() ?>/modifier">Modifier</a>
</p>
<form method="post" action="/documents/<?= $document->getId() ?>/supprimer"
    onsubmit="return confirm('Supprimer ce document ?');">
    <button type="submit">Supprimer</button>
</form>
<p>
    <a href="/catalogue">Retour au catalogue</a>
</p>