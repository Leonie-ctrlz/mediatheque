<h1><?= e($membre->getNom()) ?></h1>

<dl class="fiche">
    <dt>Numéro de carte</dt>
    <dd><?= e($membre->getNumeroCarte()) ?></dd>

    <dt>Email</dt>
    <dd><?= e($membre->getEmail()) ?></dd>
</dl>
<h2>Emprunts en cours :</h2>
<?php if ($emprunts === []): ?>
    <p>Aucun emprunt en cours.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Document</th>
                <th>À rendre le</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($emprunts as $emprunt): ?>
                <tr>
                    <td><?= e($emprunt->getDocument()->getTitre()) ?></td>
                    <td><?= $emprunt->getDateRetourPrevue()->format('d/m/Y') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<p>
    <a href="/membres">Retour aux adhérents</a>
</p>