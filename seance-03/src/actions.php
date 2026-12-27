<?php

function action_accueil(): void
{
    vue('accueil', [], NOM_APPLICATION);
}

function action_liste(): void
{
    $q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
    $etat = isset($_GET['etat']) && is_string($_GET['etat']) ? $_GET['etat'] : '';
    $stmt = connecter()->prepare(
        "SELECT id, reference, designation, etat
         FROM equipements
         WHERE designation LIKE :q AND (:etat = '' OR etat = :etat)
         ORDER BY reference"
    );
    $stmt->execute([
        'q' => '%' . $q . '%',
        'etat' => $etat,
    ]);

    vue('liste', [
        'equipements' => $stmt->fetchAll(),
        'q' => $q,
        'etat' => $etat,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare(
        'SELECT id, reference, designation, etat
         FROM equipements
         WHERE id = ?'
    );
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $stmt = $pdo->prepare(
        'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
         FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC, id DESC'
    );
    $stmt->execute([$id]);

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $stmt->fetchAll(),
    ], 'Détail de ' . $equipement['reference']);
}

function action_formulaire(): void
{
    $selection = isset($_GET['equipment']) && is_scalar($_GET['equipment'])
        ? (string) $_GET['equipment']
        : '';

    afficher_formulaire([
        'emprunteur' => '',
        'email' => '',
        'equipment' => $selection,
        'date_sortie' => '',
        'date_retour_prevue' => '',
        'remarques' => '',
    ], []);
}

function action_enregistrer(): void
{
    $valeurs = [];
    foreach (['emprunteur', 'email', 'equipment', 'date_sortie', 'date_retour_prevue', 'remarques'] as $champ) {
        $valeurs[$champ] = isset($_POST[$champ]) && is_scalar($_POST[$champ])
            ? trim((string) $_POST[$champ])
            : '';
    }

    $erreurs = [];
    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if ($valeurs['email'] === '') {
        $erreurs[] = 'L’e-mail est obligatoire.';
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L’adresse e-mail est invalide.';
    }
    if ($valeurs['date_sortie'] === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if ($valeurs['date_retour_prevue'] === '') {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if (
        $valeurs['date_sortie'] !== ''
        && $valeurs['date_retour_prevue'] !== ''
        && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']
    ) {
        $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
    }

    $equipmentId = filter_var($valeurs['equipment'], FILTER_VALIDATE_INT);
    $equipmentDisponible = false;
    if ($equipmentId !== false && $equipmentId > 0) {
        $stmt = connecter()->prepare(
            "SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'"
        );
        $stmt->execute([$equipmentId]);
        $equipmentDisponible = $stmt->fetch() !== false;
    }
    if (!$equipmentDisponible) {
        $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";
    }

    if ($erreurs) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $pdo = connecter();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            "UPDATE equipements SET etat = 'Prêté'
             WHERE id = ? AND etat = 'Disponible'"
        );
        $stmt->execute([$equipmentId]);
        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";
            afficher_formulaire($valeurs, $erreurs);
            return;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $equipmentId,
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour_prevue'],
            $valeurs['remarques'],
        ]);
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }

    $_SESSION['message_flash'] = 'Prêt enregistré.';
    rediriger('/equipements/' . $equipmentId);
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'SELECT id FROM prets
             WHERE equipement_id = ? AND date_retour_effective IS NULL
             ORDER BY date_sortie DESC, id DESC
             LIMIT 1'
        );
        $stmt->execute([$id]);
        $pretId = $stmt->fetchColumn();

        if ($pretId === false) {
            $pdo->rollBack();
            erreur(409, 'Aucun prêt en cours pour cet équipement.');
            return;
        }

        $stmt = $pdo->prepare(
            "UPDATE prets SET date_retour_effective = date('now')
             WHERE id = ? AND date_retour_effective IS NULL"
        );
        $stmt->execute([$pretId]);
        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            erreur(409, 'Ce prêt a déjà été retourné.');
            return;
        }

        $stmt = $pdo->prepare(
            "UPDATE equipements SET etat = 'Disponible' WHERE id = ?"
        );
        $stmt->execute([$id]);
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }

    $_SESSION['message_flash'] = 'Retour enregistré.';
    rediriger('/equipements/' . $id);
}

function afficher_formulaire(array $valeurs, array $erreurs): void
{
    $equipements = connecter()->query(
        "SELECT id, reference, designation
         FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    )->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
    ], 'Nouveau prêt');
}
