# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |ETU005828  |
| **Nom et prénom** |RANAIVOSON Alain Tendry Nomena  |
| **Date** | 27/12/26  |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/TendryOne/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | 8.1.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | [x] | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | [x] | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | [x] | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) |[x] | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | [x] | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
- Les pages sont organisées sous forme « une page, un fichier », avec beaucoup de répétitions.
- Le SQL et les requêtes PDO sont dispersés dans plusieurs fichiers.
- Le routage repose sur plusieurs points d’entrée directement accessibles

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|21h36 | 1 | - Dans tous les adresse visitées , la méthode ne change pas , le chemin et l'uri change en fonction de l'adresse qu'on inscrit et requete est seulement présente si on ajoute un query - Mise en place de  config.php et aussi  on a fait en sorte que  la connexion ne soit ouverte qu'une seule fois par requete  | Aucune difficulté rencontrés | |
|22h07 | 2 | Trous  complétés et mise en place des actions provisoires avec mise en place de  index.php pour  gerer le tout   avec la fonction repartir | Aucune   | |
|22H57 | 3 | Realisations  et respect du cahier de charge de A a Z | fonctions vue() , et la refactorisation total  des templates  | Consultation  de chat gpt sur les fonctions natifs de php que je ne connaissais pas , et realisation 1 par 1 des  pages demandées en copiant chaque code avec certaines modifications pour  plus de clarté dans le code  |
|00h20 | 4 |  Test de chaque routes à tester avec CURL | Aucune difficulté | |
|00h36 | 5 | Test éfféctué sur l'exposition de la base de données depuis le anvigateur | Aucune difficulté | |
|00h50 | 6 |  Defi B avec une message flash de confirmation de pret | Aucune difficulte | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Après l'utilisation de rtrim les deux chemins sont identiques tandis q'avant ils étaient considérés comme 2 chemins différents . Public est passé en tacine car on a fait php -S localhost:8000 -t public et le -t indique le dossier  racine du serveur 

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : il est utilisé pour decomposer un tableau . On distingue 404 et 405 car ils donnent des erreurs différentes ..L'intéret de convertir les paramètres en entiers est parce que dans routes on a défini grace aux regex que l'on ne  veut que des chiffres et aussi dans les fonctions actions , on a egalement typés pour que l'on ne recoit que des entiers

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :Un seul fichier PHP est accessible directement depuis le navigateur : public/index.php, Les anciennes pages répétaient l'en-tête, navigation et pied de page quón a  ecrit dans layout.php

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Tous les fichiers sensibles doivent être placés en dehors du dossier public , afin qu'ils ne soient pas directement accessibles par les utilisateurs.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` |retourne 200 |Oui |
| `GET /equipements/` |retourne 200  | Oui |
| `GET /equipements/3?q=x` |retourne 200 | Oui |
| `GET /equipements/999` |retourne 404 | oui |
| `GET /equipements/abc` |retourne 404 |oui |
| `POST /equipements` |retounre 404 | oui |
| `GET /prets/3/retour` | retourne 404 | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | retourne 409 conflict |  oui |
| `GET /index.php` | retourne 404 |oui|

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : telechargement automatique de pret.sqlite lors du test en  allant vers http://localhost:8000/pret.sqlite
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : les  codes obtenus  sont 404 
- **Explication du risque** : Lorsque que la base de donnée a ete placée dans le dossier public , on a pu  telecharger le fichier sqlite directement  en tapant  le lien  
- **Règle d'architecture retenue** : Seuls les fichiers nécessaires ouvert aux public doivent être placés dans le dossier public/. Les fichiers de configuration etc ... doivent rester en dehors de ce dossier pour empêcher leur accès depuis  le navigateur de l'utilisateur

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2  niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10min , je connaissais pas vraiment l'utilit'2 de static  mais  je savais que  c'était ce qu'on devait utilisé car j'avais déjà utiliser dans un de  mes projets
- **Prompt envoyé** : quelle est la vraie utilité de static dans la declaration de pdo?
- **Réponse retenue (résumé)** :static conserve la valeur entre les appels successifs.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune
- **Vérification effectuée (documentation, test, relecture du code)** : est avec une fonction PHP appelée plusieurs fois pour observer la conservation de la valeur
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris que static permet à une variable locale de mémoriser sa dernière valeur entre les appels d'une fonction

### Échange n° 2

- **Partie / niveau** : partie 3  
- **Essai seul avant le prompt (durée, résultat)** : 2 min ,  je ne maîtrisais pas encore le rôle de ces fonctions ni leur utilisation.
- **Prompt envoyé** : quelles sont ces fonctions extract , ob _start et ob_et_clean en php et donne moi leur utilites
- **Réponse retenue (résumé)** : extract() transforme les clés d'un tableau associatif en variables PHP.ob_start() démarre la mise en mémoire tampon pour capturer les sorties générées par PHP.ob_get_clean() récupère le contenu du buffer sous forme de chaîne de caractères, puis ferme le buffer.
Ces trois fonctions peuvent être combinées pour charger un template PHP, récupérer son HTML et l'intégrer dans une mise en page commune.
- **Réponse rejetée ou modifiée, avec la raison** : Les premières explications ont été adaptées pour mieux comprendre l'utilisation de EXTR_SKIP qi permettent de  ne pas ecraser les variables  existantes,
- **Vérification effectuée (documentation, test, relecture du code)** :  Documentation consultée pour extract().
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris que extract() permet de transformer un tableau associatif en variables, tandis que ob_start() et ob_get_clean() permettent de capturer le HTML pour faire un template




*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Warning: Constant DB_FILE already defined, this will be an error in PHP 9 in D:\ITU\m1-pret-materiel\seance-03\src\db.php on line 2 form | DB_file étaient dupliqués  | effacement de DB_FILE dans  db.php car il existe déjà dans config.php | Bien vérifier chaque fichier quand  on  fait des changements |
| Uncaught Error: Call to undefined function erreur() in D:\ITU\m1-pret-materiel\seance-03\src\router.php:24 Stack trace: #0 D:\ITU\m1-pret-materiel\seance-03\public\index.php(12): repartir('GET', '/equipements/ab...', Array) #1 {main} thrown in D:\ITU\m1-pret-materiel\seance-03\src\router.php on line 24| Erreur() n'etait pas encore défini à ce stade | Définir la fonction  dans  la prochaine partie  | regarder  les fichiers en rouge dans IDE|

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : J'ai démarré la session dans `public/index.php`. Après l'enregistrement d'un prêt ou d'un retour, j'ai placé un message dans `$_SESSION['message_flash']` avant la redirection. La mise en page affiche ensuite le message puis l'efface de la session.
- **Résultat** (captures dans `journal/seance-03/captures/`) : 
- **Limites constatées** : La session ne conserve qu'un seul message flash 

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

>  le point d'entrée unique est le dossier public  , le problème est surtout  le problème de sécurité et aussi logique et template maintenant séparé 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

>  il est le seul dossier exposé parce qu'il contient le seul dossier qu'on veut exposer aux  publiques  

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> il contient le chemin demandé par l'utilisateur et on l'isole avec parse_url()

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : ressource  non trouvée , 405 : Methodes non  autorisée

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

>  ob_start() et ob_get_clean() permettent de capturer le HTML pour faire un template HTML


**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les fonctions sont globales leurs noms peuvent entrer en conflit .Les requêtes SQL sont dans actions.php : l’accès aux données et le traitement des actions ne sont pas séparés

---

## 9. Bilan

- **Une notion maintenant claire** : Je commence à comprendre que `repartir()` parcourt les routes et appelle l’action correspondante selon la méthode et le chemin.
- **Une notion encore floue** : Le fonctionnement détaillé de `repartir()`, notamment comment les paramètres capturés sont transmis à l’action, reste à consolider.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Aucune identifiée pour le moment.
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les fonctions sont globales, ce qui peut entraîner des conflits de noms.
  2. Les requêtes SQL sont directement dans les actions, au lieu d’être dans une couche dédiée.
  3. Les formulaires POST n’ont pas de protection contre les requêtes CSRF.
- **Question à poser en début de séance 4** : Comment séparer les requêtes SQL des actions et tester les actions du routeur ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
