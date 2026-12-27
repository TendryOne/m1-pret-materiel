<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$q = $_GET['q'] ?? '';
$etat = $_GET['etat'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM equipements
        WHERE designation LIKE ?  AND (? = '' OR etat = ?)
        ORDER BY reference");

$stmt->execute(["%" . $q . "%", $etat, $etat]);
$equipements = $stmt->fetchAll();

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
  <?php require __DIR__ . "/inc/header.php" ?>

  <main class="container my-4">
    <h1 class="mb-3">Équipements</h1>
    <form method="GET" action="liste.php" class="mb-3">
      <div class="input-group">
        <input
          type="text"
          name="q"
          class="form-control"
          placeholder="Rechercher un équipement..."
          value="<?= e($_GET['q'] ?? '') ?>">
        <select name="etat" class="form-select">

          <option value="">Tous les états</option>

          <option value="Prêté"
            <?= $etat === 'Prêté' ? 'selected' : '' ?>>
            Prêté
          </option>

          <option value="Disponible"
            <?= $etat === 'Disponible' ? 'selected' : '' ?>>
            Disponible
          </option>

          <option value="En panne"
            <?= $etat === 'En panne' ? 'selected' : '' ?>>
            En panne
          </option>

        </select>

        <?php echo $etat ?>

        <button type="submit" class="btn btn-primary">
          Rechercher
        </button>
      </div>
    </form>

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