<?php

namespace App\Controllers;

use function afficher;

class AccueilController
{
    public function index(): void
    {
        afficher('accueil', [], 'Accueil');
    }
}
