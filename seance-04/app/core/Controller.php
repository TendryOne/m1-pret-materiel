<?php

namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    public function vue(string $gabarit, array $donnees, string $titre): void
    {
        extract($donnees, EXTR_SKIP);

        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    public function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public function json(array $donnees, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            $donnees,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['message' => $message], 'Erreur ' . $code);
    }
}