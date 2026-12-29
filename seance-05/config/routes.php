<?php

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;


Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /api/equipements', [EquipementController::class, 'api']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route("POST /prets/nouveau", [PretController::class, 'enregistrer']);
Flight::route("POST /prets/@id:[0-9]+/retour", [PretController::class, 'retour']);

Flight::route('GET /test-500', static function (): void {
    throw new RuntimeException('test errr');
});
Flight::map('notFound', static function () {
    erreur(404, 'Page introuvable.');
});

Flight::map("error", static function (Throwable $e) {
    error_log((string) $e);
    erreur(500, 'Erreur Globale ');
});
