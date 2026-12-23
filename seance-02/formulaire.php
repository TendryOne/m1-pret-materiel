<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Nouveau prêt | Prêt de matériel</title>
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
                    <a class="nav-link" href="liste.php">Équipements</a>
                    <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                </div>
            </div>
        </div>
    </nav>
    <button id="theme" class="btn btn-outline-primary">
        Mode sombre
    </button>

    <main class="container my-4">
        <h1 class="mb-3">Nouveau prêt</h1>
        <form action="#" method="post">
            <div class="mb-3">
                <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                <input class="form-control" type="text" id="emprunteur" name="nom" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control" type="email" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="equipement">Équipement</label>
                <select class="form-select" id="equipement" name="equipement">
                    <option value="VP-001">Vidéoprojecteur</option>
                    <option value="ORDI-001">Ordinateur</option>
                    <option value="MOUSE-001">Souris</option>
                    <option value="CLAV-001">Clavier</option>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date_sortie">Date de sortie</label>
                    <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date_retour">Retour prévu</label>
                    <input class="form-control" type="date" id="date_retour" name="date_retour" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="remarques">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
            </div>

            <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
        </form>
    </main>

    <footer class="border-top mt-4 py-3">
        <p class="mb-0 text-center text-muted">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script src="script.js"></script>

</html>