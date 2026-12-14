<h1><?= e($titre) ?></h1>

<table>
    <thead>
        <tr>
            <th>Référence</th>
            <th>Type</th>
            <th>Titre</th>
            <th>Auteur ou réalisateur</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($documents as $id => $document): ?>
        <tr>
            <td><?= e($document->getReference()) ?></td>
            <td><?= e($document->type()) ?></td>
            <td><a href="/catalogue/<?= $id ?>"><?= e($document->getTitre()) ?></a></td>
            <td><?= e($document->createur()) ?></td>
            <td><span class="pastille <?= $document->estDisponible() ? 'ok' : 'non' ?>"><?= e($document->getStatut()->libelle()) ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<nav class="pages">
<?php if ($page > 1): ?>
    <a href="/catalogue?page=<?= $page - 1 ?>">Précédent</a>
<?php endif; ?>

<?php for ($n = 1; $n <= $nbPages; $n++): ?>
    <?php if ($n === $page): ?>
        <span class="courante"><?= $n ?></span>
    <?php else: ?>
        <a href="/catalogue?page=<?= $n ?>"><?= $n ?></a>
    <?php endif; ?>
<?php endfor; ?>

<?php if ($page < $nbPages): ?>
    <a href="/catalogue?page=<?= $page + 1 ?>">Suivant</a>
<?php endif; ?>
</nav>