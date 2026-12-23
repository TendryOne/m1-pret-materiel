<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = $_GET["id"] ?? "";

$stmt = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();

$prets = [];
if ($equipement) {
    $stmt = $pdo->prepare(
        'SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective
         FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC, id DESC'
    );
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title><?= $equipement ? e($equipement['reference']) . ' | Détail' : 'Équipement introuvable' ?></title>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="liste.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                    <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                </div>
            </div>
        </div>
    </nav>
    <pre>
        <?= print_r($prets) ?>
    </pre>

    <main class="container my-4">
        <a href="liste.php">← Retour à la liste</a>

        <?php if (!$equipement): ?>
            <h1 class="mt-3">Équipement introuvable</h1>
        <?php else: ?>
            <h1 class="my-3">Détail de l'équipement</h1>
            <div class="card p-3 mb-4">
                <h2 class="h5"><?= e($equipement['reference']) ?> — <?= e($equipement['designation']) ?></h2>
                <p class="mb-2">État : <?= e($equipement['etat']) ?></p>
                <?php if ($equipement['etat'] === 'Disponible'): ?>
                    <a href="formulaire.php?equipment=<?= (int) $equipement['id'] ?>" class="btn btn-primary align-self-start">Emprunter</a>
                <?php endif; ?>
            </div>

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
        <?php endif; ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script src="script.js"></script>

</html>