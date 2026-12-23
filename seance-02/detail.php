<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Detail</title>
</head>

<body>
    <div>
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
                        <a class="nav-link" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <button id="theme" class="btn btn-outline-primary">
        Mode sombre
    </button>


    <div>
        <a class="link-offset-2 link-offset-3-hover link-underline link-underline-opacity-0 link-underline-opacity-75-hover"
            href="liste.php">
            <- retour a la liste </a>

                <div class="card p-2" style="width: 20rem;">
                    <div class=" d-flex justify-content-between">
                        <span>VP-001</span>
                        <span>Videoprojecteur</span>
                        <span class="badge text-bg-success">disponible</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Salle B12</span>
                        <span>achete en 2023</span>
                    </div>
                    <div>
                        <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
                    </div>

                </div>
                <div>
                    <h5>Historique des prets</h5>
                    <ul>
                        <li>
                            <span>Rakoto </span>
                            <span>12/11 -> 14/11</span>
                        </li>
                        <li>
                            <span>Rasoa </span>
                            <span>03/11 -> 05/11</span>
                        </li>
                    </ul>
                </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script src="script.js"></script>

</html>