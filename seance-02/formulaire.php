<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();

$Available_equipements = $pdo->query("SELECT * FROM equipements WHERE etat='Disponible' ")->fetchAll();

$emprunteur = $_POST['emprunteur'] ?? '';
$email = $_POST['email'] ?? "";
$date_sortie =  $_POST['date_sortie'] ?? "";
$date_retour_prevue = $_POST['date_retour_prevue'] ?? "";
$equipment_input = $_POST["equipment"] ?? "";
$equipment_selected = $_POST['equipment'] ?? $_GET['equipment'] ?? null;
$remarques = $_POST['remarques'] ?? '';

$Error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$emprunteur) {
        $Error[] = "Le nom est obligatoire";
    }

    if (!$email) {
        $Error[] = "email obligatoire";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $Error[] = "L'adresse email est invalide.";
    }

    if (!$date_sortie) {
        $Error[] = "La date de sortie est obligatoire.";
    }

    // Vérifier la date de retour
    if (!$date_retour_prevue) {
        $Error[] = "La date de retour prévue est obligatoire.";
    }


    if ($date_sortie && $date_retour_prevue && $date_retour_prevue < $date_sortie) {
        $Error[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    $stmt = $pdo->prepare(
        "SELECT * FROM equipements WHERE id = ? AND etat = 'Disponible'"
    );

    $stmt->execute([$equipment_input]);

    $isEquipmentAvailable = $stmt->fetch();


    if (!$isEquipmentAvailable) {
        $Error[] = "Cet équipement n'existe pas ou n'est plus disponible.";
    }

    if (count($Error) <= 0) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $stmt->execute([$equipment_input]);

            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $equipment_input,
                $emprunteur,
                $email,
                $date_sortie,
                $date_retour_prevue,
                $remarques,
            ]);

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }

        header('Location: detail.php' . "?id=$equipment_selected");
        exit;
    }
}

?>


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
    <main class="container my-4">
        <h1 class="mb-3">Nouveau prêt</h1>
        <form action="formulaire.php" method="post">
            <div class="mb-3">
                <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="equipement">Équipement</label>
                <select class="form-select" id="equipement" name="equipment">
                    <?php foreach ($Available_equipements as $equipment): ?>
                        <option value="<?= e((string) $equipment['id']) ?>" <?= (int) $equipment_selected === (int) $equipment['id'] ? 'selected' : '' ?>><?= e($equipment['reference']) ?> - <?= e($equipment['designation']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>



            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date_sortie">Date de sortie</label>
                    <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date_retour">Retour prévu</label>
                    <input class="form-control" type="date" id="date_retour" name="date_retour_prevue" value="<?= e($date_retour_prevue) ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="remarques">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
            </div>

            <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
        </form>

        <?php foreach ($Error as $e) : ?>
            <p><?= e($e) ?></p>
        <?php endforeach ?>
    </main>

    <footer class="border-top mt-4 py-3">
        <p class="mb-0 text-center text-muted">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script src="script.js"></script>

</html>