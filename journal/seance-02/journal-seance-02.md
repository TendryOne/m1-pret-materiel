# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU005828 |
| **Nom et prénom** |RANAIVOSON Alain Tendry Nomena |
| **Date** | 23/12/2026|
| **Durée réelle** |3h20 |
| **Dépôt public** | https://github.com/TendryOne/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | seance 2 : partie 7  |
| **Système et version de PHP** | 8.6.1  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | [x] |
| Connexion et requêtes avec PDO | ☐ | ☐ | [x] | ☐ |
| Requêtes préparées | ☐ | ☐ | [x] | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | [x] | ☐ |
| Échappement et failles XSS | ☐ | [x] | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21h18 | 1 | Trous complété avec succès , et execution des fichier init.php avec verification de non suivi de data/pret.sqlite  et relancement de init.php pour voir les résultats attendus à cette 2ème lancement | Aucune difficulté rencontrée durant cette partie | |
|21h31 | 2 | Trous Complété avec succès avec mise en place des conditions pour l'affichage du tableau et aussi mise en place des conditions pour les badges  | Aucune difficulté rencontrée | |
|21h52 | 3 | On a effectué les fonctionnalités demandés dans le cahier de charge ; on a testé les gestions d'erreurs et tout s'est bien pqssé , on a egalement vérifié le chqngement d'etat dans liste et tout est OK , et on a egqlement tenté d'emprunter unlivre deja emprunté et la gestion d'erreur mise en place a parfaitement fonctionné   | La difficulté reside su l'innattention , des bugs ont été présentes nottament un probleme de syntaxe sur l'utilisation de <?= ?> dans les balises  | Verifier de A à Z le code et faire des debogages pour localiser les erreurs |
|23h18 | 4 | mise en place de detail.php et modification de la redirection dans formulaire.php   | Aucune difficulté rencontrée | |
|23h40 | 5 | Les lignes identiques dans mes pages sont aux nombres de 18 lignes et on a integrer dans chaque page footer.php et header.php avec une navigation dynamique  |Aucune difficulté rencontrée  | |
|00h05 | 6 | experience éfféctué de A à z | Aucune difficulté rencontrée | |
| 00h25| 7 | Mise en place de la fonction de recherche et filtre par etat |  Aucune difficulté rencontrée| |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Aucune différence n'a été constaté durant les 2 lancement dû au requête sql dans schema.sql qui drop les tables s'ils existent et donc les données ainsi rentré sont egalement effacés , ce qui fait que on n'a pas d'erreur ou quelques choses d'inhabituels durant les 2 lancements . Le fichier .sqlite n'est pqs versionné à cause du .gitignore . PDO::ERRMODE_EXCEPTION est celui qui renvoie l'exception ou l'erreur si erreur il y a . 

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y a aucune différence entre ces deux syntaxe , juste que `<?= ... ?>` est une syntaxe raccourci de `<?php echo ... ?>` . `(int)` permet de faire une conversion de `$eq['id']` en un entier si par exemple `$eq['id']` est est une chaine caractère à cause d'une conversion i,mplicite

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : si on actualise on nous demande de soumettre une deuxieme fois le formulaire ; Donc non le resultat ne serait pas le même sans une redirection . c'est à dire qu'une redirection est nécessaire après une soumission

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : La principale différence entre include et require est que require renvoie une erreur si le fichier spécifié n'existe pas tandis que include continue d'executer le scrip meme si le fichier n'existe pas . le plus fragile dans le partage de fichier est que les variables peuvent utiliser le même nom de variable et ecraser la valeur du variable de l'autre fichier importé

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non parce qu'une requête préparé protège seulement de l'injection sql mais pas de l'attaque XSS par exemple . Non elle ne sont pas interchangebles car elles ont une role differente dqns la protection de l'applicqtion

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Afficjhage des erreurs | OUI |
| E-mail invalide | Affichage de l'erreur invalide | OUI |
| Retour antérieur à la sortie | Affichage de l'erreur   | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers liste.php | OUI|
| Actualisation (F5) après enregistrement | Demande de soumission une deuxieme fois  | OUI |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | message d'erreur equipement deja emprunte | OUI |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :  

$sql = "SELECT * FROM equipements
        WHERE designation LIKE '%$q%'";

$equipements = $pdo->query($sql)->fetchAll();
- **Recherche normale** (valeur saisie et résultat) : Ordinateur -> on a eu comme resultat l'ordinateur seul
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : Dans un premier temps après avoir rechercher une designation normale tout etait OK , lorsqu'on a fait ' OR '1'='1 il a renvoyé toutes la table parce que "1"="1" est toujours vraies donc elle renvoie toutes les lignes de la table
- **Correction appliquée** (copiez la ligne de code) :
 $stmt = $pdo->prepare("SELECT * FROM equipements
        WHERE designation LIKE ? 
        ORDER BY reference");

$stmt->execute(["%" . $q . "%"]);
$equipements = $stmt->fetchAll();
- **Résultat après correction** : OR '1'='1 n'a plus sortie toutes les tables et a renvoyé un tqblequ vide dans equipments

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  ligne 74  $pret['emprunteur']
- **Valeur enregistrée** : on a enregistré alert
- **Comportement observé dans la page** : la page a lancé un script alert xss 
- **Explication** : Le script a été lancé comme du code normal car les balises n'ont été échappé et donc l'alert est apparue  
- **Correction appliquée et résultat** : Après correction l'alert n'est plus apparue , en executant directement php detail.php on obtiendrait que les balises ont été encodé grace à l'echappement ainsi efféctué grace a cette fonction

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : J'ai donc juste ajouter une liste déroulante et donc ajouté à la query string l'etat , puis j'ai fait une requête préparé en ajoutant AND (? = '' OR etat = ?) dans la requête existante qui signifie par exemple dans cette requête que j'ai qjouté que si on veut tous les etats alors  ""="" donc c'est toujours vraie donc elle renvoie tous les états sinon si on recherche un etat disponible par exemple on passe à DIponible = "" OR etat = " Disponible " donc on retrouvera tous les etats qui sont disponible car etat = "Disponible" est vraie et le AND permet de les combiner
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** : La liste déroulante contient des états prédéfinis, ce qui signifie qu'il faut modifier le code si on veut ajouter un nouvel etat.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

>  GET pour recuperer les donnees , et POST pour ajouter du donnees

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> pour eviter les injection sql

**3. Rôle de `htmlspecialchars`, et faille évitée**

> elle permet d'encoder les caracteres speciaux et donc permet d'eviter la faille XSS

**4. Pourquoi rediriger après un POST réussi ?**

> On redirige vers POST car sinon une nouvelle requete est demandée a etre envoyee en cas de reload de la page

**5. Différence entre `include` et `require`**

> include ne renvoie pas une erreur mais require si . include continue de marcher en cas d'absence de du fichier demandé  tandis que require renvoie une erreur et le script est arreté

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>  A mesure que le projet grandit, les pages risquent de devenir longues et plus difficiles à maintenir.

---

## 9. Bilan

- **Une notion maintenant claire** : L'injection sql et faille xss . L'utilité de rediriger la page et enfin l'utilité des reqêtes préparé au lieu d'utiliser des concaténations
- **Une notion encore floue** : Tout est clair
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 0%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. 
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | [x] |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | [x] |
| Requêtes préparées | ☐ | ☐ | ☐ | [x] |
| Traitement d'un formulaire POST | ☐ | ☐ | [x] | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | [x] |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
