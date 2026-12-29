<p><a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a></p>
<h1 class="my-3">Détail de l’équipement</h1>

<section class="card p-3 mb-4">
    <h2 class="h5"><?= e($equipement['reference']) ?> — <?= e($equipement['designation']) ?></h2>
    <p class="mb-2">État :
        <span class="<?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span>
    </p>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a href="<?= e(url('/prets/nouveau') . '?equipment=' . (int) $equipement['id']) ?>"
            class="btn btn-primary align-self-start">Emprunter</a>
    <?php elseif ($equipement['etat'] === 'Prêté'): ?>
        <form method="post" action="<?= e(url('/prets/' . (int) $equipement['id'] . '/retour')) ?>">
            <button class="btn btn-outline-primary align-self-start" type="submit">Enregistrer le retour</button>
        </form>
    <?php endif; ?>
</section>

<h2 class="h4">Historique des prêts</h2>
<?php if (!$prets): ?>
    <p>Aucun prêt enregistré pour cet équipement.</p>
<?php else: ?>
    <ul class="list-group">
        <?php foreach ($prets as $pret): ?>
            <li class="list-group-item">
                <strong><?= e($pret['emprunteur']) ?></strong>
                <span> — sortie le <?= e($pret['date_sortie']) ?>, retour prévu le <?= e($pret['date_retour_prevue']) ?></span>
                <?php if ($pret['date_retour_effective']): ?>
                    <span>, retour effectif le <?= e($pret['date_retour_effective']) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
