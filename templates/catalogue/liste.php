<table>
    <tr>
        <th>Référence</th><th>Type</th><th>Titre</th><th>Créateur</th><th>Statut</th>
    </tr>
<?php foreach ($documents as $id => $document): ?>
<tr>
    <td><?= e($document->getReference()) ?></td>
    <td><?= e($document->type()) ?></td>
    <td><a href="/catalogue/<?= $id ?>"><?= e($document->getTitre()) ?></a></td>
    <td><?= e($document->createur()) ?><td>
    <td><span class="pastille <?= $document->estDisponible() ? 'ok' : 'non' ?>">
        <?= e($document->getStatut()->libelle()) ?></span></td>
</tr>
<?php endforeach; ?>
</table>