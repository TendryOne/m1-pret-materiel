<h1 class="mb-3">Nouveau prêt</h1>

<?php if ($erreurs): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($erreurs as $message): ?>
                <li><?= e($message) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= e(url('/prets/nouveau')) ?>" method="post">
    <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l’emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur"
            value="<?= e($valeurs['emprunteur']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email"
            value="<?= e($valeurs['email']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="equipment">Équipement</label>
        <select class="form-select" id="equipment" name="equipment" required>
            <option value="">Choisir un équipement disponible</option>
            <?php $selectionPresente = false; ?>
            <?php foreach ($equipements as $equipement): ?>
                <?php if ((string) $equipement['id'] === $valeurs['equipment']) { $selectionPresente = true; } ?>
                <option value="<?= (int) $equipement['id'] ?>"
                    <?= (string) $equipement['id'] === $valeurs['equipment'] ? 'selected' : '' ?>>
                    <?= e($equipement['reference']) ?> — <?= e($equipement['designation']) ?>
                </option>
            <?php endforeach; ?>
            <?php if ($valeurs['equipment'] !== '' && !$selectionPresente): ?>
                <option value="<?= e($valeurs['equipment']) ?>" selected>
                    Équipement sélectionné indisponible
                </option>
            <?php endif; ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label" for="date_sortie">Date de sortie</label>
            <input class="form-control" type="date" id="date_sortie" name="date_sortie"
                value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label" for="date_retour_prevue">Retour prévu</label>
            <input class="form-control" type="date" id="date_retour_prevue" name="date_retour_prevue"
                value="<?= e($valeurs['date_retour_prevue']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
    </div>

    <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
</form>
