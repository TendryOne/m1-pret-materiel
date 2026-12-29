<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $etat = trim((string) Flight::request()->data->etat ?? "");

        $equipements = Equipement::tous($recherche);
        if ($etat !== '') {
            $equipements = array_values(array_filter(
                $equipements,
                fn(array $equipement): bool => $equipement['etat'] === $etat
            ));
        }
        Flight::render("liste", [
            'equipements' => $equipements,
            'q' => $recherche,
            'etat' => $etat,
        ],);
    }

    public function api(): void
    {
        Flight::json(Equipement::tous());
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            echo 'err';
            return;
        }

        Flight::render('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id),
        ]);
    }
}
