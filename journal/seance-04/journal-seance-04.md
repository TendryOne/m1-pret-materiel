# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU 005828 |
| **Nom et prénom** |RANAIVOSON Alain Tendry Nomena  |
| **Date** |28/12/26  |
| **Durée réelle** | 4h08min |
| **Dépôt public** | https://github.com/TendryOne/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | seance 04 : partie 6  auto-evaluation et bilan |
| **Système et version de PHP** | 8.1.6  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | [x] | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | [x] | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | [x] | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | [x] | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | [x] | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
Fonctions globales : remplacement par des classes, contrôleurs, modèles et espaces de noms.
SQL dans actions.php : déplacement des requêtes dans une couche modèle dédiée.
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10h32| 1 | Refactorisation et mise en place des methodes de Equipements dans models/equipements en utilisant la Class Database et les méthodes statiques qui y  sont rattachés | Aucune difficulté rencontrés| |
|10h59 | 2 |Trous completes et deplacement de config.php dans config/ et mise en place puis suppression du script essai.php pour effectuer le test de  autoload | Aucune difficulté rencontré | |
|11h30 | 3 | Mise en place de Request, Controller, Router et des contrôleurs Accueil, Equipement et Pret, puis déplacement des requêtes SQL dans les modèles. | Aucune difficulté majeure | Répartition des méthodes selon les responsabilités MVC et tests des routes avec curl. |
|12h53 | 4 | Création de tests unitaires des modèles sur une base SQLite temporaire, avec vérification des méthodes d’équipement et de prêt. | Risque de modifier la vraie base pendant les tests | Utilisation de DB_FILE temporaire avant le chargement de la configuration, puis suppression de ce fichier. |
|13h29 | 5 | Ajout de la règle des 14 jours dans `Pret::valider()` et réalisation des trois audits de dépendances. | Aucune difficulté majeure | Validation centralisée dans le modèle, puis vérification avec grep. |
|14h03 | 6 | Réalisation du défi C : ajout d’une réponse JSON pour `GET /api/equipements`. | Vérifier le format de réponse et l’en-tête HTTP | test en ouvrant php-s en allant vers local /api/equipements |
  
### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` devant une méthode signifie  que cette methode appartient à cette classe . La connexion est consérvée dans une  propriété statique pour que la chaque requete utilise la meme à chaque appel au lieu d'en ouvrir une nouvelle. `self::` appelle une methode statique de d'une classe tandis que `$this->` appelle une méthode d'une instance

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle le chargeur automatique lorsqu’une classe est utilisée . Si le nom du fichier ne correspond pas au nom de la classe, la classe reste inaccessible et une erreur Class not found apparaît

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La méthode `erreur()` est publique pour pouvoir être appelée par les contrôleurs. Regrouper la validation dans `Pret::valider()` évite de répéter les règles dans le contrôleur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : le routage, les réponses HTTP, les redirections, les sessions, ni le rendu des vues car ces éléments nécessitent une requête HTTP ou un serveur comme php -S

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Deux fichiers ont été modifiés : `app/models/Pret.php` pour la règle et `tests/modeles.php` pour son test. En séance 2, plusieurs fichiers auraient dû être modifiés : formulaire, validation/action et affichage des erreurs. Le MVC concentre donc la modification dans le modèle.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 15 vérifications écrites, 15 réussies | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucun résultat | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucun résultat | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucun résultat | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | `/` : 200, `/equipements/999` : 404, `/equipements/abc` : 404, POST sur une adresse interdite : 405, retour : 302 | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : `app/models/Pret.php` pour la validation et `tests/modeles.php` pour le test.
- **Même modification dans la séance 2 : fichiers concernés** : `formulaire.php`, `actions.php` et les fichiers d’affichage des erreurs auraient dû être modifiés.
- **Conclusion sur la séparation des responsabilités** : Dans le MVC, la règle est centralisée dans le modèle ; dans l’application de la séance 2, elle serait dispersée entre plusieurs fichiers.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 20 minutes ,  j’ai essayé de séparer les requêtes SQL des contrôleurs et d’organiser les méthodes des modèles, mais je ne savais pas bien comment répartir les responsabilités entre le routeur, les contrôleurs et les modèles.
- **Prompt envoyé** : « Dans cette partie , explique simplement comment répartir les responsabilités entre Controller, Router, les contrôleurs et les modèles,  N’écris pas tout le code, explique moi juste les idees a principal a faire. »
- **Réponse retenue (résumé)** : Le routeur choisit la méthode du contrôleur à appeler, le contrôleur lit la requête et utilise les modèles, le modèle contient les requêtes SQL, les validations et les transactions, tandis que Controller fournit les méthodes communes vue(), rediriger() et erreur().
- **Réponse rejetée ou modifiée, avec la raison** : J’ai rejeté les propositions qui plaçaient du SQL dans les contrôleurs ou qui validaient le formulaire hors de Pret::valider(), car elles ne respectaient pas le cahier des charges.
- **Vérification effectuée (documentation, test, relecture du code)** : J’ai relu les fichiers MVC et vérifié les règles du cahier des charges avec des recherches sur les contrôleurs, les vues et les modèles.
- **Apprentissage (une phrase, avec vos mots)** : J’ai compris que chaque classe doit avoir une responsabilité précise : le contrôleur orchestre, le modèle manipule les données et la vue affiche uniquement le résultat.

### Échange n° 2

- **Partie / niveau** : partie 4, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 20 minutes , j’ai commencé à écrire les vérifications des modèles, mais je ne savais pas comment isoler les tests avec une base temporaire ni comment fermer correctement SQLite sous Windows.
- **Prompt envoyé** : « Explique simplement comment écrire un test PHP pour les modèles avec une base SQLite temporaire, sans me donner ou ecrire la reponse complete mais juste pour me guider »
- **Réponse retenue (résumé)** : Il faut définir `DB_FILE` avant de charger la configuration, créer la base temporaire avec `schema.sql`, appeler les méthodes des modèles, compter les résultats avec une fonction de vérification, puis supprimer la base temporaire.
- **Réponse rejetée ou modifiée, avec la raison** : J’ai adapté les explications au script demandé et évité une bibliothèque de tests externe. J’ai aussi ajouté les vérifications spécifiques aux méthodes `tous()`, `trouver()`, `disponibles()`, `valider()`, `enregistrer()` et `rendre()`.
- **Vérification effectuée (documentation, test, relecture du code)** : J’ai exécuté `php tests/modeles.php`, obtenu 14 vérifications réussies et vérifié que la base temporaire était supprimée sans modifier la base réelle.
- **Apprentissage (une phrase, avec vos mots)** : Les tests des modèles permettent de vérifier les données et les règles métier directement, avec une base isolée, sans passer par les contrôleurs ni le navigateur.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : Ajout de `json()` dans le contrôleur de base, puis d’une action d’API dans `EquipementController` et de la route `GET /api/equipements`.
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** : L’API expose seulement la liste complète des équipements ; elle ne gère pas encore la pagination ni les filtres.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle gère les données et les règles métier , la vue affiche les données , le contrôleur reçoit la requête et coordonne modèle et vue.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le contrôleur peut appeler le modèle et choisir une vue , le modèle ne dépend ni du contrôleur ni de la vue.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur inclut automatiquement le fichier d’une classe utilisée , son espace de noms et son nom indiquent son chemin et son fichier.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Pour vérifier rapidement les règles métier et les données, indépendamment des vues et des requêtes HTTP.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode `static` s’appelle sur la classe, comme `Equipement::tous()` , une méthode d’instance s’appelle sur un objet, comme `$this->vue()`.

**6. Deux limites de ce MVC fait maison**

> Le routeur et le chargeur automatique sont rudimentaires ; le projet ne fournit pas d’outils intégrés avancés pour gérer les erreurs et tester les contrôleurs.

---

## 9. Bilan

- **Une notion maintenant claire** : Le contrôleur coordonne la requête, le modèle et la vue.
- **Une notion encore floue** : Comment le routeur appelle dynamiquement la méthode du contrôleur et lui transmet les paramètres capturés.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `app/core/Router.php`, ligne 31 : `$controleur->$methodeControleur(...array_map('intval', $captures));`
- **Part du travail assistée par l'IA** (estimation en %) : Environ 60 %.
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routeur et la déclaration des routes.
  2. Le chargement automatique des classes.
  3. Le rendu des vues et la gestion des réponses HTTP.
- **Question à poser en début de séance 5** : Comment un framework fournit-il ces outils et organise-t-il le code MVC ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | [x] | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | [x] | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ |[x] | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ |[x] | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | [x] | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
