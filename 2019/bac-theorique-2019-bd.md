<!-- NAV_BAR -->
> [🏠 README](../README.md) · [📄 PDF](./bac-theorique-2019-bd.pdf) · [✅ Corrigé](./bac-theorique-2019-bd-corrige.pdf) · [⬅️ 2018 Contrôle](../2018/bac-theorique-2018-controle-bd.md) · [2019 Contrôle ➡️](../2019/bac-theorique-2019-controle-bd.md)
<!-- /NAV_BAR -->

# RÉPUBLIQUE TUNISIENNE — MINISTÈRE DE L'ÉDUCATION

## EXAMEN DU BACCALAURÉAT — SESSION 2019

| Session | Épreuve | Section | Durée | Coefficient |
| :--- | :--- | :--- | :--- | :--- |
| **Session principale** | Bases de données | Sciences de l'informatique | 2h | 1.5 |

*Le sujet comporte 4 pages numérotées de 1/4 à 4/4.*  
*La page 1/4 est à remplir par le candidat et à rendre avec sa copie.*

---

## Page 1/4 — Feuille à compléter par le candidat

| Informations du candidat | | | Signature des surveillants |
| :--- | :--- | :--- | :--- |
| **Section :** ........................ | **N° d'inscription :** .................. | **Série :** ............. | .......................... |
| **Nom et prénom :** ................................................................... | | | .......................... |
| **Date et lieu de naissance :** ...................................................... | | | |

---

*Épreuve : Bases de données - Section : Sciences de l'informatique - Session principale 2019*  
*Feuille à compléter par le candidat et à rendre avec sa copie.*

### Exercice 1 (4 points)

**A.** Entourer la bonne proposition, parmi les 3 fournies dans la liste mise entre parenthèses, afin de compléter chacune des phrases suivantes.

En SQL, pour :

a) retirer des droits attribués à un utilisateur, on utilise la commande **(GRANT, REVOKE, DELETE)**.  
b) attribuer une valeur initiale à une colonne d'une table, on utilise la clause **(DEFAULT, CHECK, VALUE)**.  
c) ajouter un nouvel utilisateur à une base de données, on utilise la commande **(CREATE USER, ADD USER, INSERT USER)**.  
d) désactiver une contrainte d'intégrité de table, on utilise l'option **(DROP, ENABLE, DISABLE)**.

**B.** Dans un contexte de base de données et pour chacune des propositions suivantes, mettre dans la case correspondante, la lettre **V** si la proposition est correcte ou la lettre **F** dans le cas contraire.  
**(N.B: IL peut y avoir plusieurs propositions correctes.)**

a) **La contrainte d'intégrité référentielle :**

- [ ] interdit des valeurs différentes entre une clé étrangère et la clé primaire correspondante
- [ ] interdit des doublons dans une clé étrangère
- [ ] interdit des doublons dans une clé primaire
- [ ] définit les valeurs autorisées d'une colonne

b) **En SQL, pour maintenir la contrainte d'intégrité référentielle de suppression, on ajoute la clause, ON DELETE CASCADE :**

- [ ] à la clé primaire
- [ ] dans la table mère
- [ ] à la clé étrangère
- [ ] dans la table fille

c) **En SQL, une contrainte d'intégrité peut être assurée par la (ou les) clause(s) :**

- [ ] NOT NULL
- [ ] PRIMARY KEY
- [ ] FOREIGN KEY
- [ ] REFERENCES

---

## Page 2/4

### Exercice 2 (7.5 points)

Android est un système d'exploitation à code source ouvert. Il est conçu pour des smartphones, tablettes tactiles, PDA, terminaux mobiles, etc.

Soit la base de données ci-après, permettant de gérer les systèmes d'exploitation installés sur un ensemble d'appareils, et décrite par la représentation textuelle simplifiée et **incomplète** suivante :

NOYAU (<u>**IdNoy**</u>, LibNoy)

SYSTEME (<u>**IdSyst**</u>, VersionSyst, DateSortie, IdNoy#)

COUCHE (<u>**CodeCou**</u>, LibCou, IdSyst#)

APPLICATION (CodeApp, LibApp, TypeApp, CodeCou#)

APPAREIL (<u>**CodeAppareil**</u>, LibAppareil)

1. On s'intéresse à la table **APPLICATION** :
   - **a-** Quelle est l'anomalie qui existe dans cette table ?
   - **b-** Ecrire une requête SQL permettant de remédier à l'anomalie détectée et maintenir l'intégrité de la base.

2. Soit la contrainte *« **Un seul système Android est installé sur un même appareil** »*.
   - **a-** Donner la nouvelle représentation textuelle de la table concernée en respectant cette contrainte.
   - **b-** Ecrire une requête SQL permettant de tenir compte de cette contrainte.

3. Soit la contrainte : *« **Les applications nouvellement développées peuvent appartenir à plusieurs couches différentes** »*.
   - **a-** Parmi les 2 solutions proposées ci-après, quelle est, celle qui permet de satisfaire cette contrainte ? (Répondre par **1** ou **2**).

| Solution | Étapes |
| :--- | :--- |
| **Solution 1** | 1- Supprimer la clé étrangère **IdSyst** de la table **COUCHE**<br>2- Supprimer la colonne **IdSyst** de la table **COUCHE**<br>3- Créer une table relation entre les tables **SYSTEME** et **COUCHE** |
| **Solution 2** | 1- Supprimer la clé étrangère **CodeCou** de la table **APPLICATION**<br>2- Supprimer la colonne **CodeCou** de la table **APPLICATION**<br>3- Créer une table relation entre les tables **APPLICATION** et **COUCHE** |

   - **b-** Ecrire les requêtes SQL correspondant à la solution retenue, sachant que les clés primaires de toutes les tables sont des chaînes de caractères formées au maximum de 5 caractères.

4. Ecrire les requêtes SQL permettant d'afficher :
   - **a-** les versions des systèmes apparus durant l'année **2018**.
   - **b-** la liste des libellés des noyaux de chaque système de la base, triée par ordre alphabétique croissant.
   - **c-** le nombre de systèmes dont le libellé du noyau est « **Linux** ».

---

## Page 3/4

### Exercice 3 (8.5 points)

On se propose de concevoir une base de données intitulée « **Boutique_En_Ligne** » qui gère les commandes en ligne d'un site marchand de vente de matériel informatique. Pour cela, on donne les règles de gestion ci-après et les annexes **A**, **B** et **C**.

Tout internaute désirant réaliser une transaction commerciale, doit tout d'abord, s'inscrire comme client dans la base de données (Voir **Annexe A**).

Pour qu'un client puisse lancer une commande, il doit suivre les étapes suivantes :

1. S'authentifier en tant que client.
2. Choisir, la catégorie puis l'article à commander, en fonction des informations affichées (Le libellé de l'article, ses caractéristiques, la quantité en stock, le prix unitaire, son image) puis saisir la quantité à commander. (Voir **Annexe B**)
3. Répéter l'étape 2, pour tous les articles à commander.
4. Valider le contenu du panier (Voir **Annexe C**)

On note que :

- les articles du site sont classés par catégorie.
- Un client peut commander plusieurs paniers.
- Le panier d'un client contient un ou plusieurs articles commandés.
- Un article peut figurer dans plusieurs paniers.

**Travail demandé :**

Afin de concevoir cette base de données, on vous demande de :

1. Dresser la liste des colonnes (**Nom de la colonne, Description, Type**) dans un tableau, en se basant sur les annexes **A**, **B** et **C**. (Une colonne peut être de type image)
2. Définir dans un autre tableau, la liste des identifiants des sujets nécessaires au développement de cette base. (**Sujet, Nom de l'identifiant, Description, Type**).
3. Déduire la représentation textuelle de cette base de données tout en précisant les clés primaires et les clés étrangères.

#### Annexe A : Formulaire d'inscription d'un client

- **Nom & prénom\*** : Foulena Bent Foulen
- **Adresse postale\*** : 20, Rue de l'Indépendance, 1956 Tunis
- **Tel\*** : 99 999 999
- **E-mail\*** : Foulena@Mail.tn
- **Mot de passe\*** : `********`
- Bouton : `[VALIDER]`

\* Champ obligatoire

---

## Page 4/4

#### Annexe B : Sélection des articles à commander de la catégorie « Stockage & Composants »

**Les différentes catégories d'articles, proposées à la vente :**

| Téléphonie & Tablette ▾ | Ordinateur & PC portable ▾ | Accessoires & Périphériques | <u>Stockage & Composants</u> ▾ | Impression ▾ | Image et son ▾ | Electroménager |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: |

| | **Carte Mémoire** | **Clé USB** | **Disque Dur Externe** |
| :--- | :--- | :--- | :--- |
| **Image** | *(Image carte mémoire microSD Verbatim avec adaptateur)* | *(Image clé USB SanDisk)* | *(Image disque dur externe noir)* |
| **Caractéristiques** | Capture vidéo en 4K ultra HD. (64 Go) | Connecteurs: USB 3.0 et Micro USB - 16 Go Garantie 1 an | Poids 170g –(2.5" USB 3.0 / 1 To) - Garantie 2 ans |
| **Quantité en stock** | 176 | 23 | 78 |
| **Prix unitaire** | 141,000 TND | 20,500 TND | 160,000 TND |
| **Quantité à commander** | 4 | 10 | 5 |
| **Action** | `[AJOUTER AU PANIER]` | `[AJOUTER AU PANIER]` | `[AJOUTER AU PANIER]` |

#### Annexe C : Validation du contenu du panier n°12345

**Panier n° :** 12345

**CONTENU DU PANIER**

| Image | Article | Quantité commandée | Prix unitaire | Total |
| :--- | :--- | :---: | :---: | :---: |
| *(Vignette carte mémoire)* | **Carte Mémoire** | 4 | 141,000 | 564,000 |
| *(Vignette clé USB)* | **Clé USB** | 10 | 20,500 | 205,000 |
| *(Vignette disque dur externe)* | **Disque Dur Externe** | 5 | 160,000 | 800,000 |

**Montant à payer :** 1569,000

**LIVRAISON**

- **Email :** Foulena@Mail.tn
- **Date de la commande :** 15/05/2019
- **Date de la livraison :** 17/05/2019
- Bouton : `[VALIDER]`
