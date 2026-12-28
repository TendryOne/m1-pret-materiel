<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    if ($etat === "Disponible") {
        return "badge text-bg-success";
    } elseif ($etat === "Prêté") {
        return "badge text-bg-warning";
    }

    return "badge text-bg-danger";
}

function url(string $chemin): string
{
    return $chemin;
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require __DIR__ . '/../templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    require __DIR__ . '/../templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);

    vue('erreur', [
        'message' => $message
    ], 'Erreur ' . $code);
}
