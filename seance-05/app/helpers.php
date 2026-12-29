<?php

function afficher(string $gabarit, array $donnees, string $titre): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

function erreur(int $code, string $message)
{
    Flight::render('erreur', ['message' => $message], 'contenu');
    Flight::render('layout', ['titre' => 'Erreur ' . $code], 'pageComp');
    Flight::halt($code, (string) Flight::view()->get('pageComp'));
}

function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    if ($etat === 'Disponible') {
        return 'badge text-bg-success';
    }
    if ($etat === 'Prêté') {
        return 'badge text-bg-warning';
    }
    return 'badge text-bg-danger';
}

function url(string $chemin): string
{
    return $chemin;
}
