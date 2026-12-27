<?php
$location = $_SERVER["REQUEST_URI"]

?>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="liste.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
            aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher le menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <div class="navbar-nav">
                <a class="nav-link <?= $location === "/liste.php" ? 'active' : ''  ?>" aria-current="page" href="liste.php">Équipements</a>
                <a class="nav-link <?= $location === "/formulaire.php" ? 'active' : ''  ?>" href="formulaire.php">Nouveau prêt</a>
            </div>
        </div>
    </div>
</nav>