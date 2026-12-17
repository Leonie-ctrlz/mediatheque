<h1><?= e($titre) ?></h1>

<table>
    <thead>
        <tr>
            <th>Carte</th>
            <th>Nom</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($membres as $membre): ?>
            <tr>
                <td><?= e($membre->getNumeroCarte()) ?></td>
                <td><a href="/membres/<?= $membre->getId() ?>"><?= e($membre->getNom()) ?></a></td>
                <td><?= e($membre->getEmail()) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>