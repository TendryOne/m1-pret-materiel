<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;
use function afficher;
use function erreur;

class EquipementController
{
    public function liste(): void
    {
        $request = Flight::request();
        $recherche = trim((string) ($request->query->q ?? ''));
        $etat = trim((string) ($request->query->etat ?? ''));

        $equipements = Equipement::tous($recherche);
        if ($etat !== '') {
            $equipements = array_values(array_filter(
                $equipements,
                fn(array $equipement): bool => $equipement['etat'] === $etat
            ));
        }
        afficher('liste', [
            'equipements' => $equipements,
            'q' => $recherche,
            'etat' => $etat,
        ], 'Équipements');
    }

    public function api(): void
    {
        Flight::json(Equipement::tous());
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            erreur(404, 'Équipement introuvable.');
        }

        afficher('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id),
        ], 'Détail de ' . $equipement['reference']);
    }
}
