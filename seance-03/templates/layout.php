<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
</head>

<body>
    <?php
    $chemin = chemin_courant();
    $equipementsActif = $chemin === '/equipements' || str_starts_with($chemin, '/equipements/');
    $pretsActif = $chemin === '/prets/nouveau';
    ?>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <div class="navbar-nav">
                    <a class="nav-link <?= $equipementsActif ? 'active' : '' ?>"
                        <?= $equipementsActif ? 'aria-current="page"' : '' ?>
                        href="<?= e(url('/equipements')) ?>">Équipements</a>
                    <a class="nav-link <?= $pretsActif ? 'active' : '' ?>"
                        <?= $pretsActif ? 'aria-current="page"' : '' ?>
                        href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <?php if (isset($_SESSION['message_flash'])): ?>
            <div class="alert alert-success" role="status">
                <?= e($_SESSION['message_flash']) ?>
            </div>
            <?php unset($_SESSION['message_flash']); ?>
        <?php endif; ?>
        <?= $contenu ?>
    </main>

    <footer class="border-top mt-4 py-3">
        <p class="mb-0 text-center text-muted">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>