<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $requete): void
    {
        $cheminConnu = false;

        foreach ($this->routes as [$methode, $motif, $action]) {
            if (preg_match($motif, $requete->chemin(), $captures) !== 1) {
                continue;
            }

            $cheminConnu = true;
            if ($methode !== $requete->methode()) {
                continue;
            }

            array_shift($captures);
            [$classe, $methodeControleur] = $action;
            $controleur = new $classe($requete);
            $controleur->$methodeControleur(...array_map('intval', $captures));
            return;
        }

        http_response_code($cheminConnu ? 405 : 404);
        $message = $cheminConnu
            ? 'Méthode non autorisée pour cette adresse.'
            : 'Page introuvable.';

        $erreur = new Controller($requete);
        $erreur->erreur($cheminConnu ? 405 : 404, $message);
    }
}