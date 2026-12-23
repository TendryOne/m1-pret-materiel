<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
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

  <button id="theme" class="btn btn-outline-primary">
    Mode sombre
  </button>

  <main class="container my-4">
    <h1 class="mb-3">Équipements</h1>
    <div class="table-responsive">
      <?php if (count($equipements) >= 0) : ?>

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
            <?php foreach ($equipements as $eq): ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>

                <td>
                  <?php if ($eq['etat'] === "Disponible") : ?>
                    <span class="badge text-bg-success"><?= e($eq['etat']) ?></span>
                  <?php elseif ($eq['etat'] === "Prêté") : ?>
                    <span class="badge text-bg-warning"><?= e($eq['etat']) ?></span>
                  <?php else : ?>
                    <span class="badge text-bg-danger"><?= e($eq['etat']) ?></span>
                  <?php endif ?>

                </td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        <?php else : ?>
          <div>
            <p>Aucun equipements</p>
          </div>
        <?php endif ?>
        </table>
    </div>

  </main>

  <footer class="border-top mt-4 py-3">
    <p class="mb-0 text-center text-muted">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script src="script.js"></script>

</html>