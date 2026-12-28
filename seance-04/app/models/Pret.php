<?php

namespace App\Models;

use App\Core\Database;
use App\Models\Equipement;

class Pret
{
    public static function deEquipement(int $equipementId): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
             FROM prets
             WHERE equipement_id = :id
             ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $equipementId]);

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if (($valeurs['emprunteur'] ?? '') === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }
        if (($valeurs['email'] ?? '') === '') {
            $erreurs[] = "L’e-mail est obligatoire.";
        } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L’adresse e-mail est invalide.";
        }
        if (($valeurs['date_sortie'] ?? '') === '') {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }
        if (($valeurs['date_retour_prevue'] ?? '') === '') {
            $erreurs[] = 'La date de retour prévue est obligatoire.';
        }
        if (
            ($valeurs['date_sortie'] ?? '') !== ''
            && ($valeurs['date_retour_prevue'] ?? '') !== ''
            && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']
        ) {
            $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
        }
        if (
            ($valeurs['date_sortie'] ?? '') !== ''
            && ($valeurs['date_retour_prevue'] ?? '') !== ''
            && $valeurs['date_retour_prevue'] >= $valeurs['date_sortie']
        ) {
            $sortie = new \DateTimeImmutable($valeurs['date_sortie']);
            $retour = new \DateTimeImmutable($valeurs['date_retour_prevue']);
            if ($sortie->diff($retour)->days > 14) {
                $erreurs[] = 'La durée du prêt ne peut pas dépasser 14 jours.';
            }
        }

        $equipementId = filter_var($valeurs['equipment'] ?? '', FILTER_VALIDATE_INT);
        if (
            $equipementId === false
            || $equipementId <= 0
            || !Equipement::estDisponible((int) $equipementId)
        ) {
            $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): bool
    {
        $equipementId = (int) filter_var($valeurs['equipment'], FILTER_VALIDATE_INT);
        $pdo = Database::connexion();

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );
            $stmt->execute([':id' => $equipementId]);
            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets
                 (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
            );
            $stmt->execute([
                ':equipement_id' => $equipementId,
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour_prevue'],
                ':remarques' => $valeurs['remarques'],
            ]);

            $pdo->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function rendre(int $equipementId): bool
    {
        $pdo = Database::connexion();

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'SELECT id FROM prets
                 WHERE equipement_id = :id AND date_retour_effective IS NULL
                 ORDER BY date_sortie DESC, id DESC
                 LIMIT 1'
            );
            $stmt->execute([':id' => $equipementId]);
            $pretId = $stmt->fetchColumn();

            if ($pretId === false) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                "UPDATE prets SET date_retour_effective = date('now')
                 WHERE id = :id AND date_retour_effective IS NULL"
            );
            $stmt->execute([':id' => (int) $pretId]);
            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Disponible' WHERE id = :id"
            );
            $stmt->execute([':id' => $equipementId]);

            $pdo->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}