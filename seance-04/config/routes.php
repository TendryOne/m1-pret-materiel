<?php
return [
    ['GET',  '#^/$#',                       [App\Controllers\AccueilController::class, 'index']],
    ['GET',  '#^/equipements$#',            [App\Controllers\EquipementController::class, 'liste']],
    ['GET',  '#^/api/equipements$#',        [App\Controllers\EquipementController::class, 'api']],
    ['GET',  '#^/equipements/([0-9]+)$#', [App\Controllers\EquipementController::class, 'detail']],
    ['GET',  '#^/prets/nouveau$#',          [App\Controllers\PretController::class, 'formulaire']],
    ['POST', '#^/prets/nouveau$#',          [App\Controllers\PretController::class, 'enregistrer']],
    ['POST', '#^/prets/([0-9]+)/retour$#', [App\Controllers\PretController::class, 'retour']],
];
