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
          <tr>
            <td>VP-001</td>
            <td>Vidéoprojecteur</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a class="btn btn-outline-primary btn-sm" href="detail.php?item=videoprojecteur">Voir</a></td>
          </tr>
          <tr>
            <td>ORDI-001</td>
            <td>Ordinateur</td>
            <td><span class="badge text-bg-warning">Prêté</span></td>
            <td><a class="btn btn-outline-primary btn-sm" href="detail.php?item=ordinateur">Voir</a></td>
          </tr>
          <tr>
            <td>MOUSE-001</td>
            <td>Souris</td>
            <td><span class="badge text-bg-danger">En panne</span></td>
            <td><a class="btn btn-outline-primary btn-sm" href="detail.php?item=souris">Voir</a></td>
          </tr>
          <tr>
            <td>CLAV-001</td>
            <td>Clavier</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a class="btn btn-outline-primary btn-sm" href="detail.php?item=clavier">Voir</a></td>
          </tr>
          <!-- à ajouter : 3 autres équipements -->
        </tbody>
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