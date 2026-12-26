<!-- NAV_BAR -->
> [🏠 README](../README.md) · [📄 PDF](./bac-theorique-2021-controle-bd.pdf) · [⬅️ 2021 Principale](../2021/bac-theorique-2021-bd.md) · [2020 Principale ➡️](../2020/bac-theorique-2020-bd.md)
<!-- /NAV_BAR -->

# EXAMEN DU BACCALAURÉAT — SESSION 2021 (Session de contrôle)

**RÉPUBLIQUE TUNISIENNE — MINISTÈRE DE L'ÉDUCATION**

| | | |
| :--- | :--- | :--- |
| **Section** : ............................ | **N° d'inscription** : .................... | **Série** : ............ |
| **Nom et prénom** : ................................................................ | | **Signature des surveillants** |
| **Date et lieu de naissance** : ................................................ | | ........................ |
| | | ........................ |

---

*Épreuve : **Bases de données** - Section : **Sciences de l'informatique** - Session de contrôle 2021*
*Le sujet comporte 5 pages numérotées de 1/5 à 5/5.*

*La page **1/5** est à compléter par le candidat et à rendre avec sa copie.*

---

## Exercice 1 (3 points)

Dans un contexte de base de données, mettre une croix (**X**) dans la case qui correspond à la bonne réponse pour chacune des propositions suivantes :

1. La contrainte d'intégrité référentielle permet de/d' :
   - [ ] interdire les doublons dans une clé primaire
   - [ ] interdire les doublons dans une clé étrangère
   - [ ] vérifier la validité des valeurs d'une colonne dans une table
   - [ ] modifier automatiquement la valeur d'une clé étrangère en cas de mise à jour de la valeur de la clé primaire correspondante

2. En langage SQL, pour ajouter une clé primaire dans une table existante, on utilise une requête avec la syntaxe suivante :
   - [ ] `ALTER TABLE <nom_table> ADD <nom_colonne> NOT NULL`
   - [ ] `ALTER TABLE < nom_table > ADD REFERENCES < nom_table > (<nom_colonne >)`
   - [ ] `ALTER TABLE < nom_table > MODIFY < nom_colonne > PRIMARY KEY`
   - [ ] `ALTER TABLE < nom_table > ADD PRIMARY KEY (<nom_colonne>)`

3. En langage SQL, la clause permettant d'éviter les redondances dans le résultat d'une requête de sélection est :
   - [ ] `DISTINCT`
   - [ ] `GROUP BY`
   - [ ] `ORDER BY`
   - [ ] `WHERE`

> *Page 1 sur 5*

---

| RÉPUBLIQUE TUNISIENNE | EXAMEN DU BACCALAURÉAT — SESSION 2021 | Session de contrôle |
| :---: | :---: | :---: |
| **MINISTÈRE DE L'ÉDUCATION** | **Épreuve** : Bases de données | **Section** : Sciences de l'informatique |
| | **Durée** : 2h | **Coefficient de l'épreuve** : 1.5 |

**N° d'inscription** : `[ ][ ][ ][ ][ ][ ]`

\*\*\*\*\*

*Le sujet comporte 5 pages numérotées de 1/5 à 5/5.*
*La page 1/5 est à remplir par le candidat et à rendre avec sa copie.*

## Exercice 2 (3 points)

Soit la table **STOCK** d'une base de données permettant à une société de confection textile de gérer la vente de vêtements dans différentes boutiques.

Dans ce qui suit, on donne la représentation textuelle de cette table ainsi que la description de ses colonnes et un extrait de son contenu.

**Représentation textuelle**

- **STOCK** ( IdArt, IdBout, QteStock )

**Description des colonnes**

| Nom | Description |
| :--- | :--- |
| IdArt | Identifiant de l'article |
| IdBout | Identifiant de la boutique |
| QteStock | Quantité en stock |

**Extrait du contenu**

| IdArt | IdBout | QteStock |
| :---: | :---: | :---: |
| 11542 | 0001 | 52 |
| 13525 | 0002 | 100 |
| 62784 | 0001 | 130 |
| 13525 | 0003 | 10 |
| 62784 | 0002 | 15 |
| 78321 | 0001 | 0 |

### Questions

1. En se référant aux éléments ci-dessus, répondre aux questions suivantes :
   - **a.** Quelle est la contrainte d'intégrité non respectée lors de la création de cette table ?
   - **b.** Pourquoi la colonne **IdArt** ne peut pas être considérée comme étant une clé primaire de cette table ?
   - **c.** Proposer une clé primaire pour cette table.

2. Qu'appelle-t-on la contrainte qui oblige les utilisateurs à saisir des valeurs positives dans la colonne « **QteStock** » ?

> *Page 2 sur 5*

---

## Exercice 3 (6 points)

Soit «**DB_Sejours**» la base de données simplifiée permettant à une association de gérer différents types de séjours (Culturel, Loisir, Aventure, etc.). Cette association organise des séjours au profit de ses adhérents vers plusieurs pays du monde pendant différentes périodes de l'année.

Dans ce qui suit, on propose la représentation textuelle de la base de données «**DB_Sejours**» :

- **PAYS** (<u>**IdPays**</u>, NomPays)
- **TYPESEJOURS** (<u>**CodeType**</u>, LibType)
- **SEJOURS** (<u>**NumSej**</u>, IdPays#, CodeType#, DateDebut, DateFin)

Soit la description des colonnes des tables de cette base :

| Nom | Description | Type | Contrainte |
| :--- | :--- | :--- | :---: |
| IdPays | Identifiant du pays | Entier | |
| NomPays | Nom du pays | Texte | |
| CodeType | Code du type de séjour | Entier | |
| LibType | Libellé du type de séjour | Texte | |
| NumSej | Numéro du séjour | Entier | |
| DateDebut | Date de début du séjour | Date | Non vide |
| DateFin | Date de fin du séjour | Date | Non vide |

**N.B.** On suppose que les tables **PAYS** et **TYPESEJOURS** sont déjà créées et non encore remplies.

### Questions

1. Ecrire la requête SQL permettant de créer la table **SEJOURS**.

2. Ecrire la requête SQL permettant d'ajouter la contrainte de domaine sur les colonnes **DateDebut** et **DateFin** de sorte que **DateDebut** soit inférieure à **DateFin**.

3. On se propose d'insérer dans la base de données le séjour N° **125** relatif au type de séjour de code **3** et de libellé **"Aventure"**, vers **"Kenya"**, pays d'identifiant **88** pendant la période du **25/08/2021** au **04/09/2021**.

   Ecrire les requêtes SQL permettant d'insérer les données relatives à ce séjour dans les différentes tables.

> *Voir suite au verso ☞*
>
> *Page 3 sur 5*

---

## Exercice 4 (8 points)

La société privée « **Express_Transport** » est spécialisée dans le transport de passagers dans un réseau urbain de bus.

Ci-dessous, la représentation textuelle de la base de données simplifiée qu'elle utilise pour gérer ses différents voyages.

- **CONDUCTEUR** (<u>**MatCond**</u>, NomPreCond, TelCond, AdrCond)
- **VILLE** (<u>**CodeVil**</u>, NomVil)
- **BUS** (<u>**ImmatBus**</u>, DateCirBus, EtatBus)
- **TRAJET** (<u>**NumTraj**</u>, KmTraj, CodeVilDep#, CodeVilArr#)
- **VOYAGE** (<u>**IdVoy**</u>, DateHeuDep, DateHeuArr, MatCond#, NumTraj#, ImmatBus#)

Soit la description des colonnes des tables de la base de données « **Express_Transport** » :

| Nom | Description | Type | Taille | Contrainte |
| :--- | :--- | :--- | :---: | :--- |
| MatCond | Matricule du conducteur | Entier | | |
| NomPreCond | Nom et prénom du conducteur | Texte | 15 | |
| TelCond | Téléphone du conducteur | Entier | 8 | |
| AdrCond | Adresse du conducteur | Texte | 30 | |
| CodeVil | Code de la ville | Texte | 5 | |
| NomVil | Nom de la ville | Texte | 20 | |
| ImmatBus | Immatriculation du bus | Texte | | |
| DateCirBus | Date de mise en circulation du bus | Date | | |
| EtatBus | Etat du bus | Caractère | | 'S' : En service<br>'H' : Hors service |
| NumTraj | Numéro du trajet | Entier | | |
| KmTraj | Distance parcourue en kilomètre | Entier | | |
| CodeVilDep | Code de la ville de départ | Texte | | |
| CodeVilArr | Code de la ville d'arrivée | Texte | | |
| IdVoy | Identifiant du voyage | Entier | | |
| DateHeuDep | Date et heure de départ du voyage | Date et Heure | | Non vide |
| DateHeuArr | Date et heure d'arrivée du voyage | Date et Heure | | |

> *Page 4 sur 5*

---

### Questions

1. Afin d'obtenir des statistiques sur le nombre de voyageurs, l'administrateur se propose d'ajouter dans la table **VOYAGE** une nouvelle colonne intitulée « **NbrVoyageurs** » dont les valeurs doivent être strictement supérieures à **8**.

   Ecrire la requête SQL permettant d'ajouter cette colonne.

2. Ecrire les requêtes SQL permettant d'afficher :
   - **a.** la liste des bus (**ImmatBus, DateCirBus**) dont l'année de mise en circulation est supérieure ou égale à **2020**.
   - **b.** la liste des bus (toutes les informations) qui sont hors service.
   - **c.** la liste des conducteurs (**MatCond , NomPreCond, TelCond**) ayant conduit le bus immatriculé **"220 TU 5738"** tout en évitant d'afficher plusieurs fois un même conducteur.
   - **d.** la liste des voyages (**NumTraj, ImmatBus, DateHeuDep**) dont la ville de départ est **"Tunis"**, triée par ordre croissant de leurs dates et heures de départ.
   - **e.** pour chaque bus, son immatriculation et le **nombre de kilomètres** parcourus.

> *Page 5 sur 5*
