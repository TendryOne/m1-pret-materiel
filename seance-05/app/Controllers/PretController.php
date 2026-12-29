<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;
use function afficher;
use function erreur;

class PretController
{
    public function formulaire(): void
    {
        $request = Flight::request();
        $this->afficherFormulaire([
            'emprunteur' => '',
            'email' => '',
            'equipment' => trim((string) ($request->query->equipment ?? '')),
            'date_sortie' => '',
            'date_retour_prevue' => '',
            'remarques' => '',
        ], []);
    }

    public function enregistrer(): void
    {
        $request = Flight::request();
        $valeurs = [
            'emprunteur' => trim((string) ($request->data->emprunteur ?? '')),
            'email' => trim((string) ($request->data->email ?? '')),
            'equipment' => trim((string) ($request->data->equipment ?? '')),
            'date_sortie' => trim((string) ($request->data->date_sortie ?? '')),
            'date_retour_prevue' => trim((string) ($request->data->date_retour_prevue ?? '')),
            'remarques' => trim((string) ($request->data->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);
        if ($erreurs !== []) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        if (!Pret::enregistrer($valeurs)) {
            $this->afficherFormulaire($valeurs, [
                "Cet équipement n'existe pas ou n'est plus disponible.",
            ]);
            return;
        }

        $_SESSION['message_flash'] = 'Prêt enregistré.';
        Flight::redirect('/equipements/' . (int) $valeurs['equipment']);
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        if (!Pret::rendre($id)) {
            erreur(409, 'Aucun prêt en cours pour cet équipement.');
        }

        $_SESSION['message_flash'] = 'Retour enregistré.';
        Flight::redirect('/equipements/' . $id);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }
}