<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur' => '',
            'email' => '',
            'equipment' => $this->requete->get('equipment'),
            'date_sortie' => '',
            'date_retour_prevue' => '',
            'remarques' => '',
        ], []);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'equipment' => $this->requete->post('equipment'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour_prevue' => $this->requete->post('date_retour_prevue'),
            'remarques' => $this->requete->post('remarques'),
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
        $this->rediriger('/equipements/' . (int) $valeurs['equipment']);
    }

    public function retour(int $id): void
    {
        if (!Pret::rendre($id)) {
            $this->erreur(409, 'Aucun prêt en cours pour cet équipement.');
            return;
        }

        $_SESSION['message_flash'] = 'Retour enregistré.';
        $this->rediriger('/equipements/' . $id);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }
}