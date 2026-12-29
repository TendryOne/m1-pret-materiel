# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** |ETU005828  |
| **Nom et prénom** | RANAIVOSON Alain Tendry Nomena |
| **Date** | 29/12/2026  |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/TendryOne/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |  |
| **Système et version de Composer et PHP** | 8.1.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | [x]| ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | [x] | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | [x] | ☐ |
| Lire le code source d'une bibliothèque | ☐ | [x] | ☐ | ☐ |
| Comparer code maison et framework | ☐ | [x] | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
 1. Le routeur et la déclaration des routes.
  2. Le chargement automatique des classes.
  3. Le rendu des vues et la gestion des réponses HTTP.
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|15h31 | 1 | configuration de autoload dans composer.json | une erreur sést affichés  lors des tests  | Correction du dossier models en Models pour correspondre aux normes psr-4 |
|15h58 | 2 | Trous complétés et Refactorisation des  routes dans config/routes.php  | Erreur du paramètres lors du test  de /equipements/3  | La documentation a permis de savoir que flight extrait sous forme de chaine de caractère |
|16h57 | 3 | Refactorisation et migration de controller et vues , et respect des cahiers de charge et testdes routes et tests/modeles.php | la comprehension de certaines methodes fournis par Flight comme Flight::halt() et l'utilisation de Flight::map() | Consultation de la documentation et question à l'IA sur l'utilisation de ces derniers |
|18h04 | 4 | Remplissage des Tableaux de comparaison entre Flight et MVC fait  à la main | Aucune difficulté | |
|18h31 | 5 | Lecture du code Flight : regex des routes, réponse 405 et redirection. | Repérer où Flight décide du statut. | Suivi de `Router::route()` et lecture de `Engine`. |
|18h52 | 6 | `Experience C` : Mise en place du catch globale des errreurs | Aucune difficultés rencontrés  | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : Composer.lock contient tous les dépendances installées avec leurs version . On le versionne pour que tous les développeurs qui participent à la mise en place de l'application puissent avoir la meme version . Composer install installe les dépendances tandis que composer update met à jours des dépendances déjà installé

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est flight qui crée le controleur . Si une méthode déclare un paramètre int $id alors il y a erreur car flight  reçoit sous forme de chaine de caractères donc cela provoque une erreur 500 si on mets un param`tre en int $id

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight allège l'écriture de plusieurs fonctions en quelques lignes seulement

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : En séance 4, mon routeur gérait les routes et erreurs manuellement ; Flight le fait automatiquement, et son code source révèle les détails comme le 405 et la redirection 303.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | Retourne 200 | OUI |
| `GET /equipements/2` |retourne 200 | OUI |
| `GET /equipements/abc` |retourne 404 en tant que page introuvable c'est a dire qu'il declenche notfound  | OUI |
| `GET /equipements/999` |retourne 404 en tant que equipement introuvable | OUI |
| `POST /prets/nouveau` avec des données invalides | retourne des erreurs  | OUI |
| `POST /prets/nouveau` avec des données valides (code de redirection) | Réponse de redirection 303 ; après suivi de la redirection, la page cible retourne 200 avec le message flash | OUI |
| `GET /prets/3/retour` (route déclarée en POST seulement) | Retourne 405 : la route existe, mais elle n’accepte pas GET | OUI |
| `php tests/modeles.php` |Tous les tests passe | OUI |

---

## Partie 4 : Comparaison de Flight et MVC fait a la main
| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---:|
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()` lisaient `$_SERVER` et normalisaient le chemin. | Flight lit la méthode pour router la requête ; `Flight::request()->url` fournit le chemin utilisé par la navigation. | ≈ 10 |
| Correspondance des routes | `Router::repartir()` parcourait le tableau des routes et testait les motifs avec `preg_match()`. | Les routes sont déclarées avec `Flight::route()` ; Flight les parcourt et appelle le contrôleur. | ≈ 30 |
| Paramètres d'URL | Le routeur récupérait les captures et les convertissait avec `array_map('intval', ...)`. | `@id:[0-9]+` contraint le paramètre ; Flight le transmet comme chaîne et le contrôleur le convertit. | ≈ 5 |
| Lecture de GET et POST | `Request::get()` et `Request::post()` lisaient directement `$_GET` et `$_POST`. | Les contrôleurs lisent les propriétés `query` et `data` de `Flight::request()`. | ≈ 10 |
| Rendu des vues | `Controller::vue()` utilisait `ob_start()`, `require` et un tampon pour insérer le contenu dans le layout. | `Flight::render()` rend la vue de contenu et l'insère dans `layout.php`. | ≈ 7 |
| Réponses 404 et 405 | Le routeur distinguait lui-même l'URL inconnue (404) de la méthode incorrecte (405), puis rendait la page d'erreur. | `Flight::map('notFound', ...)` personnalise le 404 ; Flight renvoie 405 par défaut si la route existe mais n'accepte pas la méthode demandée. | ≈ 10 |
| Redirection | `Controller::rediriger()` envoyait `Location` puis arrêtait le script ; le statut par défaut était 302. | `Flight::redirect()` effectue la redirection avec le statut par défaut 303. | ≈ 4 |
| Chargement des classes | `app/autoload.php` contenait un chargeur écrit à la main pour l'espace de noms `App\`. | Composer charge les classes via la règle PSR-4 déclarée dans `composer.json`  | ≈ 20 |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : Dans `vendor/flightphp/core/flight/net/Route.php`, ligne 151, il devient `(?P<id>[0-9]+)`.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : La réponse est 405, déclenchée dans `Engine.php` ligne 702 puis envoyée par `_methodNotFound()` ligne 912.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : Flight utilise 303 (`Engine.php`, ligne 928), contre 302 avec `header('Location: ...')` en séance 4.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2 
- **Essai seul avant le prompt (durée, résultat)** : 10 min , je ne savais pas comment utiliser les Methodes Flight::map() 
- **Prompt envoyé** : Tu peux m'expliquer l'utilité de Flight::map() et comment l'utiliser?
- **Réponse retenue (résumé)** : Sans ces map(), il afficherait ses réponses par défaut .
- **Réponse rejetée ou modifiée, avec la raison** : Aucune  réponse rejetée
- **Vérification effectuée (documentation, test, relecture du code)** : Consulation de documentation et google
- **Apprentissage (une phrase, avec vos mots)** : Elle sert à remplacer les fonctions internes de Flight par ma fonction 

### Échange n° 2

- **Partie / niveau** : partie 2
- **Essai seul avant le prompt (durée, résultat)** : 10 min , je ne savais  pas comment je pourrais implémenter afficher()
- **Prompt envoyé** :  Comment Fontionne Flight::render() si on a un Layout
- **Réponse retenue (résumé)** : Lorsqu'om utilise Flight::render() avec un layout, il y a deux rendus successifs
- **Réponse rejetée ou modifiée, avec la raison** : Aucune
- **Vérification effectuée (documentation, test, relecture du code)** : Documentation
- **Apprentissage (une phrase, avec vos mots)** :  Pour afficher un layout avec la vue , il faut mettre 2 methodes render  l'un pour le contenu de la page et l'autre pour le layout

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|ÉCHEC - Exception : Class "App\Models\Equipement" not found | models au lieu de Models | On a modifié models en  Models car cela ne correspondait pas aux normes psr-04 | Bien respecter les majuscules et miniscules car  autoloader est sensible à la casse |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : On a  juste mis dans config/routes.php un Flight::map("error") avec l'utilisation de  fonction natif  error_log pour la journalisation . Commme error est déja une méthodes implémentée par Flight alors avec map on le remplace par ma fonction de callback
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** : Le journal est écrit dans le terminal  et non journalisé d ans un fichier .log

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer permet d'installer des dépendances  utiles à un projet

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> ``composer.lock` suffit à elle meme dans la versionning parce qu'elle contient dejà tous les dépendances nécessaire à un projet . On ne versionne pas vendor car on peut recupérer toutes les dépendances grace à `composer.lock`. et aussi vendor est un assez gros fichier comme node_modules dans Js donc le versionner prendrais du temps.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> On utilise Flight::route("/exempleDeRoutes", [Class:class ,'methode'])

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> le code est moins court et plus lisible que mon cod MVC fait  maison .

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Il ne fournit ni l'accès aux données  ni validations

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> On utilise un micro-framework car  cela facilite l'ecriture de  code car beaucoup de fonctions assez difficiles à ecrire est dejà implémentés dans le micro-Framework ce qui facilite gravement le développement . L'inconvenient est que l'on doit chercher quelle méthode  fait quoi dans une documentation car on ne sait pas qui fait  quoi .

---

## 9. Bilan

- **Une notion maintenant claire** : Flight gère le routage, la requête et le rendu des vues
- **Une notion encore floue** : Le chemin complet d’une requête dans Flight jusqu’à l’appel du contrôleur.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `vendor/flightphp/core/flight/Engine.php`, ligne 702 : `$this->methodNotFound($lastRouteExecuted);`
- **Part du travail assistée par l'IA** (estimation en %) :  30%.
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. L'installation s'est bien passé
  2.
  3. 
- **Question à poser en début de séance 6** : Comment conteneuriser l’application PHP et la lancer avec Docker ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ |[x] |
| Déclarer des routes avec contraintes | ☐ | ☐ | [x] | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | [x] |
| Lire le code source d'une bibliothèque | ☐ | ☐ | [x] | ☐ |
| Comparer code maison et framework | ☐ | ☐ | [x] | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
