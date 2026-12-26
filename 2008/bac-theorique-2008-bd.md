<!-- NAV_BAR -->
> [🏠 README](../README.md) · [📄 PDF](./bac-theorique-2008-bd.pdf) · [✅ Corrigé](./bac-theorique-2008-bd-corrige.pdf) · [⬅️ 2009 Contrôle](../2009/bac-theorique-2009-controle-bd.md) · [2008 Contrôle ➡️](../2008/bac-theorique-2008-controle-bd.md)
<!-- /NAV_BAR -->

# RÉPUBLIQUE TUNISIENNE — MINISTÈRE DE L'ÉDUCATION ET DE LA FORMATION
## EXAMEN DU BACCALAURÉAT — SESSION DE JUIN 2008
### NOUVEAU RÉGIME — SESSION PRINCIPALE

| Champ | Détail |
| :--- | :--- |
| **SECTION** | SCIENCES DE L'INFORMATIQUE |
| **ÉPREUVE** | BASES DE DONNÉES |
| **DURÉE** | 2 h |
| **COEF** | 1,5 |

*Les réponses doivent être rédigées sur cette même feuille qui doit être remise à la fin de l'épreuve avec la feuille de copie.*

---

## Partie I (8 points)

### Exercice 1 (2 points)

Les questions suivantes sont posées dans un contexte des bases de données :

a) Qu'appelle-t-on une clé étrangère dans une table ?

```text
....................................................................................
....................................................................................
....................................................................................
....................................................................................
```

b) Quel est le rôle d'un formulaire dans une base de données ?

```text
....................................................................................
....................................................................................
```

### Exercice 2 (6 points)

Dans un contexte des bases de données, donner le résultat de chacune des requêtes suivantes :

***Requête 1 :***
```sql
SELECT NumCl, NomCl, TelCl, AdrCl
    FROM Client ;
```

```text
....................................................................................
....................................................................................
```

***Requête 2 :***
```sql
CREATE TABLE Eleve
(Mat_Eleve varchar(10) primary key,
Nom_Eleve varchar(30)
);
```

```text
....................................................................................
....................................................................................
....................................................................................
```

***Requête 3 :***
```sql
INSERT INTO Eleve (Mat_Eleve, Nom_Eleve, Prenom_Eleve, Classe)
VALUES ('1472008', 'Ben Salem', 'Ayoub', '4SI') ;
```

```text
....................................................................................
....................................................................................
```

---

## Page 2

*(Cadre d'identification du candidat : Section, N° d'inscription, Série, Nom et prénom, Date et lieu de naissance, Signatures des surveillants)*

## Partie II (12 points)

### Exercice 1 (6 points)

Une institution assure des formations en informatique dans différents modules (Bureautique, Bases de données, Réseaux, Internet etc.).
Des enseignants spécialistes assurent la formation de ces modules.
Les participants s'inscrivent dans ces modules.
L'institution se propose de gérer ces formations en utilisant un SGBDR.
On vous propose une représentation graphique, incomplète, d'une base de données intitulée ***formation*** :

| PARTICIPANT | INSCRIPTION | MODULE | ENSEIGNANT |
| :--- | :--- | :--- | :--- |
| Num_Part | .................... | Id_Mod | Id_Ens |
| Nom_Part | .................... | Lib_Mod | Nom_Ens |
| Pren_Part | .................... | Dat_Début | Pren_Ens |
| Adr_Part | .................... | Id_Ens | Spécialité_Ens |
| Tél_Part | .................... | | |
| Email_Part | .................... | | |

**❶** Un module est suivi par plusieurs participants. Dans le tableau précédent, compléter la table **INSCRIPTION** (donner les colonnes nécessaires à cette table).

**❷** Déterminer la clé primaire de chaque table.

| Table | Clé primaire |
| :--- | :--- |
| **PARTICIPANT** | |
| **INSCRIPTION** | |
| **MODULE** | |
| **ENSEIGNANT** | |

---

## Page 3

> **NE RIEN ECRIRE ICI**

**❸** Etablir les liens entre les tables en complétant le tableau suivant :

| Table mère | Table fille | Clé primaire | Clé étrangère |
| :--- | :--- | :--- | :--- |
| ........................ | ........................ | ........................ | ........................ |
| ........................ | ........................ | ........................ | ........................ |
| ........................ | ........................ | ........................ | ........................ |
| ........................ | ........................ | ........................ | ........................ |

**❹** Donner la représentation textuelle de cette base.

```text
....................................................................................
....................................................................................
....................................................................................
....................................................................................
```

**❺** Ecrire la requête SQL qui permet de :

a) Déterminer le nombre de participants du module 'Algorithmique'

```text
....................................................................................
....................................................................................
....................................................................................
....................................................................................
```

b) Chercher la liste des participants (Nom, prénom et téléphone) pour le module 'Bases de données' qui aura lieu le '17/06/2008'.

```text
....................................................................................
....................................................................................
....................................................................................
....................................................................................
....................................................................................
```

---

## Page 4

> **NE RIEN ECRIRE ICI**

### Exercice 2 (6 points)

A partir de la description suivante :

- **ENSEIGNANT (<u>**Mat_Ens**</u>, Nom_Ens, Prenom_Ens, Specialite_Ens, Code_cls#)**
- **ELEVE (<u>**Mat_Elv**</u>, Nom_Elv, Prenom_Elv, Moyenne_Elv, Code_cls#)**
- **CLASSE (<u>**Code_cls**</u>, Lib_cls)**

Ecrire les commandes SQL permettant de rechercher :

a) la liste de toutes les classes (Lib_cls) ;
b) la liste de tous les élèves (Nom_Elv, Prenom_Elv) de la classe de code "4SI1" ;
c) la liste de tous les élèves qui ont une moyenne supérieure ou égale à 10 (Nom_Elv, Prenom_Elv, Moyenne_Elv) de la classe dont le code est "4SI2" ;
d) la liste des élèves, classée par ordre croissant des libellés classe (Lib_Cls, Nom_Elv, Prenom_Elv);
