<h1><?= e($titre) ?></h1>

<?php if ($retards === []) : ?>
    <p>Aucun emprunt en retard.</p>

<?php else : ?>
    <table>
        <thead>
            <tr>
                <th>Document</th>
                <th>Adhérent</th>
                <th>Courriel</th>
                <th>À rendre le</th>
                <th>Retard</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($retards as $emprunt) : ?>
                <tr>
                    <td><?= e($emprunt->getDocument()->getTitre()) ?></td>
                    <td><?= e($emprunt->getMembre()->getNom()) ?></td>
                    <td><?= e($emprunt->getMembre()->getEmail()) ?></td>
                    <td><?= $emprunt->getDateRetourPrevue()->format('d/m/Y') ?></td>
                    <td><?= $emprunt->joursDeRetard($aujourdhui) ?> jour(s)</td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif; ?>