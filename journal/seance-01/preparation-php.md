
# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | ETU005828|
| **Système** (Windows, macOS, Linux et version) | Windows|
| **Méthode d'installation** | telechargement du threadSafe .zip |
| **Durée de l'installation** | 15 |


## Résultats des tests


**Test 1, `php -v` :**


PHP 8.6.1 (cli) (built: Dec 15 2026 21:31:05) (ZTS Visual C++ 2026 x64)
Copyright © The PHP Group and Contributors
Built by The PHP Group
Zend Engine v4.6.1, Copyright © Zend by Perforce
    with Zend OPcache v8.6.1, Copyright ©, by Zend by Perforce



**Test 2, extensions :**


mbstring
pdo_sqlite
sqlite3




**Test 3, `php test.php` :**


PHP 8.6.1 fonctionne
SQLite OK : Aina


**Test 4, serveur intégré** (fonctionne : oui ou non) : Oui


## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
|PHP Warning:  'C:\WINDOWS\SYSTEM32\VCRUNTIME140.dll' 14.42 is not compatible with this PHP build linked with 14.52 in Unknown on line 0 |  Visual C++ Redistributable version vieux du redistributable  | Installation de la derniere version |


## Usage de l'IA (si utilisée)


Prompt envoyé, réponse retenue, vérification effectuée :

