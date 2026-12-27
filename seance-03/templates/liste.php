<h1 class="mb-3">Équipements</h1>
<form method="get" action="<?= e(url('/equipements')) ?>" class="mb-3">
    <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Rechercher un équipement..."
            value="<?= e($q) ?>">
        <select name="etat" class="form-select" aria-label="Filtrer par état">
            <option value="" <?= $etat === '' ? 'selected' : '' ?>>Tous les états</option>
            <option value="Prêté" <?= $etat === 'Prêté' ? 'selected' : '' ?>>Prêté</option>
            <option value="Disponible" <?= $etat === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
            <option value="En panne" <?= $etat === 'En panne' ? 'selected' : '' ?>>En panne</option>
        </select>
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </div>
</form>

<?php if (!$equipements): ?>
    <p>Aucun équipement ne correspond à la recherche.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Référence</th>
                    <th scope="col">Désignation</th>
                    <th scope="col">État</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipements as $equipement): ?>
                    <tr>
                        <td><?= e($equipement['reference']) ?></td>
                        <td><?= e($equipement['designation']) ?></td>
                        <td><span class="<?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span></td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                                href="<?= e(url('/equipements/' . (int) $equipement['id'])) ?>">Voir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
