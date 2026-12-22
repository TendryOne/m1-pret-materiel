# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU005828|
| **Nom et prénom** |RANAIVOSON Alain Tendry Nomena |
| **Date** | 22/12/2026 |
| **Durée réelle** |1h55 |
| **Dépôt public** | https://github.com/TendryOne/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | [x]  | ☐ |
| Formulaire HTML | ☐ | ☐ |[x]  | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | [x]  | ☐ |
| Grille Bootstrap | [x]  | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | [x]  | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|18h46 | 1 |<span style="color:green">liste.html </span> completé (11 trous)  avec  3  equipements saisis , passé au validateur mais le serveur w3c a repondu avec une erreur 503   | recherche de validateur similaire  | Aucune solution n'a été trouvée pour cause que  chaque validateur était indisponible |
|19h01 | 2 |<span style="color:green">formulaire.html </span> complété avec ajout des equipements sur option , on a tésté le formulaire et car il n'y avait pas encore de traitement de donnée donc la soumission a fini par page introuvable  | Aucune difficulté rencontrée | |
|19h17 | 3 | mise en place des stylisation et utilisation de bootstrap dans le  procédé | la mise ne place de la stylisation de la navigation  | adaptation des exemples fournis par bootstrap pour la navigation |
|20h10 | 4 | test de la responsivité et capture d'ecran effectuée | Aucune difficulté  | |
| 20h18| 5 | mise en place et stylisation légère de la page detail.html  | stylisation du bouton Retour à la liste | consultation de la documentation et application des exemples présentée dans bootstrap |
|20h34 | 6 | mise en place du theme sombre en utilisant un script javascript | Aucune difficulte | |

### Questions posées par le TP+

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport est utilisé pour que la page s'adapte à la taille de l'écran que ce soit  en mobile ou en desktop. on separe thead  et tbody necessairement pour la lisibilite du code c'est à dire pour qu'on puisse séparer l'en-tete et le corps du t ableau 

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : l'id sert à identifié un élément et name sert surtout pour l'envoi à un serveur , pour identifier la donnée qu'on envoie au serveur . Name est celui qui servirq à php

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie donc à 992px  et la classe est donc navbar-expand-lg 

---

## 3. Journal IA



### Échange n° 1

- **Partie / niveau** : partie 3
- **Essai seul avant le prompt** (durée, résultat) : 15 min. J'ai essayé de comprendre comment utiliser Bootstrap pour construire la mise en page de mon devoir. Je connaissais quelques classes, mais je ne savais pas bien lesquelles utiliser ni comment organiser les éléments.
- **Prompt envoyé** :« Donne-moi un tutoriel Bootstrap pour débutant afin de réaliser ce devoir. Je veux apprendre ce qui est necessaire , avec des explications et des exemples simples, sans réaliser le devoir à ma place. »
- **Réponse retenue** (résumé) : Un tutoriel progressif sur Bootstrap 5 présentant les notions essentielles
- **Réponse rejetée ou modifiée**, avec la raison : Les solutions donnant directement le code complet du devoir ont été écartées, car mon objectif était de comprendre Bootstrap et de réaliser moi-même les différentes étapes.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Consultation de la documentation officielle Bootstrap 5 et test sur le projet
- **Apprentissage** (une phrase, avec vos mots) : j'ai appris l'utilite de bootstrap dans la definition rapide des classes , mais je trouve qu'elle presente des limites et ajoute quelques couches de difficultes par rapport au css à la main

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

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|Correction de la page html qui ne redirigeait pas vers la page html correspondantes | utilisation de "/page.html" dans href | utilisation de "page.html" | Faire plus attention |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A , mode sombre
- **Démarche suivie** : creation du fichier script.js puis on a relié le script à chacune des pages html , puis on a mis un id au bouton utilisé pour le mode sombre pour pouvoir le recuperer dans  script.js , on ajoute un evenement de click au bouton qui ajoute l'attribut data-bs-theme pour pouvoir apres toggle l'attribut pour avoir le theme sombre et clair . 
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : si on veut utiliser d'autres couleurs pour le mode clair et sombre ; c'est plus compliqués car j'ai rencontré une erreur visuel lors de la mise en place où j'avais mis bg-light et que le thème so,bre ne s'est pqs bien appliqué sur celui là

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> nav : pour contenir les navigations du sites
    footer : pied de page
    header : sert a contenir l'en-tete d'une page
    section : .....

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> pour pouvoir focus l'input lors du click au label

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> .....

**4. Différence entre `container` et `container-fluid`**

> container-fluid : occupe 100% de la largeur disponible
container : augment selon la taille

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> style.css prone selon sa place dans head

**6. Intérêt et coût d'un framework CSS**

> la personnalisation est limitee sur un framework css , il y a gain de temps si bien maitrisé

---

## 7. Bilan

- **Une notion maintenant claire** : Apprentissage des notions de bootstrap
- **Une notion encore floue** : bootstrap n'est pas encore suffisament acquise 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : detail.html ,ligne 17-20
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ |[x] |
| Formulaire HTML | ☐ | ☐ | ☐ |[x] |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | [x] |  |
| Grille Bootstrap | ☐ | [x] | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | [x] | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x]Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
