<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        $pdo = Database::connexion();

        if ($recherche === '') {
            return $pdo->query(
                'SELECT * FROM equipements ORDER BY reference'
            )->fetchAll();
        }

        $stmt = $pdo->prepare(
            'SELECT * FROM equipements
             WHERE designation LIKE :recherche
             ORDER BY reference'
        );
        $stmt->execute([
            ':recherche' => '%' . $recherche . '%',
        ]);

        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare(
            "SELECT * FROM equipements
             WHERE etat = 'Disponible'
             ORDER BY reference"
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "SELECT 1 FROM equipements
             WHERE id = :id AND etat = 'Disponible'"
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetchColumn() !== false;
    }

    public static function decompte(): array
    {
        $rows = Database::connexion()->query(
            'SELECT etat, COUNT(*) AS nombre
             FROM equipements
             GROUP BY etat'
        )->fetchAll();

        $decompte = [];
        foreach ($rows as $row) {
            $decompte[$row['etat']] = (int) $row['nombre'];
        }

        return $decompte;
    }
}
