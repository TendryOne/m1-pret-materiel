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

  <?php require __DIR__ . '/inc/footer.php' ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script src="script.js"></script>

</html>