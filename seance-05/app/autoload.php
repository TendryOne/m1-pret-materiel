<?php
spl_autoload_register(function (string $classe): void {
    $prefixe = 'App\\';
    if (!str_starts_with($classe, $prefixe)) {
        return;
    }
    if ($classe === 'App\Models\Equipement') {
        require __DIR__ . '/models/Equipment.php';
        return;
    }

    $relative = str_replace('\\', '/', substr($classe, strlen($prefixe)));
    if (str_starts_with($relative, 'Models/')) {
        $relative = 'models/' . substr($relative, strlen('Models/'));
    }
    if (str_ends_with($relative, '/Equipement.php')) {
        $relative = 'models/Equipment.php';
    }
    $chemin = __DIR__ . '/' . $relative . '.php';
    if (is_file($chemin)) {
        require $chemin;
    }
});
