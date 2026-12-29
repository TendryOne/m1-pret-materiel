<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->requete->get('q');
        $etat = $this->requete->get('etat');

        $equipements = Equipement::tous($recherche);
        if ($etat !== '') {
            $equipements = array_values(array_filter(
                $equipements,
                fn (array $equipement): bool => $equipement['etat'] === $etat
            ));
        }

        $this->vue('liste', [
            'equipements' => $equipements,
            'q' => $recherche,
            'etat' => $etat,
        ], 'Équipements');
    }

    public function api(): void
    {
        $this->json(Equipement::tous());
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            $this->erreur(404, 'Équipement introuvable.');
            return;
        }

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id),
        ], 'Détail de ' . $equipement['reference']);
    }
}