<?php

$dbTemporaire = tempnam(sys_get_temp_dir(), 'pret-test-');
define('DB_FILE', $dbTemporaire);

require __DIR__ . '/../config/config.php';

require __DIR__ . "/../vendor/autoload.php";

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    if ($condition) {
        echo "OK - $message\n";
    } else {
        echo "ÉCHEC - $message\n";
        $echecs++;
    }
}

try {
    $pdo = Database::connexion();
    $pdo->exec(file_get_contents(__DIR__ . '/../schema.sql'));

    $tous = Equipement::tous();
    verifier(count($tous) === 4, 'tous() retourne les quatre équipements');
    verifier($tous[0]['reference'] === 'CA-007', 'tous() trie les équipements par référence');

    $recherche = Equipement::tous('portable');
    verifier(count($recherche) === 1, 'tous("portable") filtre par désignation');
    verifier(($recherche[0]['reference'] ?? '') === 'PC-014', 'tous("portable") retourne le bon équipement');

    verifier(Equipement::trouver(1) !== false, 'trouver() trouve un identifiant existant');
    verifier(Equipement::trouver(999) === false, 'trouver() refuse un identifiant inexistant');

    verifier(count(Equipement::disponibles()) === 2, 'disponibles() retourne les équipements disponibles');

    $valeursValides = [
        'emprunteur' => 'Test',
        'email' => 'test@example.com',
        'equipment' => '1',
        'date_sortie' => '2026-12-28',
        'date_retour_prevue' => '2027-01-11',
        'remarques' => 'test test test tesda sa  dasdas',
    ];
    verifier(Pret::valider($valeursValides) === [], 'valider() accepte un prêt valide');

    $emailInvalide = $valeursValides;
    $emailInvalide['email'] = 'adresse-invalide';
    verifier(
        in_array("L’adresse e-mail est invalide.", Pret::valider($emailInvalide), true),
        'valider() rejette un e-mail invalide'
    );

    $equipementPreté = $valeursValides;
    $equipementPreté['equipment'] = '2';
    verifier(
        in_array("Cet équipement n'existe pas ou n'est plus disponible.", Pret::valider($equipementPreté), true),
        'valider() rejette un équipement déjà prêté'
    );

    $dureeInvalide = $valeursValides;
    $dureeInvalide['date_retour_prevue'] = '2027-01-12';
    verifier(
        in_array('La durée du prêt ne peut pas dépasser 14 jours.', Pret::valider($dureeInvalide), true),
        'valider() rejette un prêt dépassant 14 jours'
    );

    verifier(Pret::enregistrer($valeursValides), 'enregistrer() crée le prêt');
    verifier(Equipement::trouver(1)['etat'] === 'Prêté', 'enregistrer() change l’état en Prêté');

    verifier(Pret::rendre(1), 'rendre() termine le prêt');
    verifier(Equipement::trouver(1)['etat'] === 'Disponible', 'rendre() remet l’état à Disponible');
} catch (Throwable $exception) {
    echo "ÉCHEC - Exception : " . $exception->getMessage() . "\n";
    $echecs++;
} finally {
    Database::fermer();
    $pdo = null;
    gc_collect_cycles();
    if (is_file($dbTemporaire)) {
        unlink($dbTemporaire);
    }
}

exit($echecs === 0 ? 0 : 1);
