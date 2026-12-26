<!-- NAV_BAR -->
> [🏠 README](../README.md) · [📄 PDF](./bac-theorique-2015-bd.pdf) · [✅ Corrigé](./bac-theorique-2015-bd-corrige.pdf) · [⬅️ 2014 Contrôle](../2014/bac-theorique-2014-controle-bd.md) · [2015 Contrôle ➡️](../2015/bac-theorique-2015-controle-bd.md)
<!-- /NAV_BAR -->

<!-- Page 1/8 -->

| RÉPUBLIQUE TUNISIENNE<br>MINISTÈRE DE L'ÉDUCATION<br>EXAMEN DU BACCALAURÉAT<br>SESSION 2015 | Épreuve : **Bases de Données** |
| :--- | :--- |
| | Durée : **2 h** |
| | Coefficient : **1,5** |
| Section : **Sciences de l'informatique** | **Session principale** |

*Le sujet comporte 8 pages numérotées de 1/8 à 8/8.*
*Les réponses doivent être rédigées sur ces mêmes feuilles qui doivent être remises à la fin de l'épreuve.*

---

## Exercice 1 : (5 points)

**I)** Pour chacune des propositions suivantes, encadrer *l'un des termes proposés entre parenthèses* afin d'avoir le bon sens des phrases.

**a)** Une **(information, base de données, fiche)** peut être définie comme une collection de données structurées et enregistrées ensemble sans redondances.

**b)** L'intégrité **(de domaine, référentielle, de table)** correspond à un ensemble de valeurs admissibles.

**c)** Le langage de **(définition, contrôle, manipulation)** de données permet de définir les permissions accordées aux différents utilisateurs de la base de données.

**d)** L'opération de **(jointure, projection, sélection)** consiste à extraire un sous-ensemble de colonnes d'une table.

**e)** La commande SQL **(UPDATE, MODIFY, ALTER TABLE)** permet de modifier la structure d'une table existante. Il est ainsi possible d'ajouter, de supprimer ou de modifier une ou plusieurs colonnes existantes.

**f)** Les **(états, formulaires, requêtes)** correspondent à des résultats d'interrogation destinés à être imprimés.

**g)** **(La traçabilité, La confidentialité, L'authentification)** consiste à s'assurer de l'identité d'un utilisateur avant de lui donner l'accès à une base de données (login, mot de passe, ...).

---
*Page 1/8*

<!-- Page 2/8 -->

**II)** Soit la représentation graphique suivante d'une base de données simplifiée représentant la gestion médicale dans un centre hospitalier.

#### Schéma relationnel (représentation graphique)

- **Medicament** (<u>**Code_Medic**</u>, Libelle)
- **Consultation** (<u>**Num_Consult**</u>, Date_Consult, Mat_Med, Mat_Pat)
- **Medecin** (<u>**Mat_Med**</u>, Nom_Med)
- **Prescription** (<u>**Num_Consult**</u>, <u>**Code_Medic**</u>, Nb_Prises)
- **Patient** (<u>**Mat_Pat**</u>, Nom_Pat)

**Relations (cardinalités 1 — ∞) :**
- `Medicament` (`Code_Medic`) `1` ——— `∞` `Prescription` (`Code_Medic`)
- `Consultation` (`Num_Consult`) `1` ——— `∞` `Prescription` (`Num_Consult`)
- `Medecin` (`Mat_Med`) `1` ——— `∞` `Consultation` (`Mat_Med`)
- `Patient` (`Mat_Pat`) `1` ——— `∞` `Consultation` (`Mat_Pat`)

**1)** Proposer une représentation textuelle de la base de données présentée ci-dessus.

**2)** En se référant à la représentation graphique présentée ci-dessus, cocher la bonne réponse pour chacune des questions suivantes :

- **a)** Un patient peut-il effectuer plusieurs consultations ?
  - [ ] Oui
  - [ ] Non
- **b)** Un médecin peut-il recevoir plusieurs patients durant la même consultation ?
  - [ ] Oui
  - [ ] Non
- **c)** Peut-on prescrire plusieurs médicaments dans une même consultation ?
  - [ ] Oui
  - [ ] Non
- **d)** Deux médecins différents peuvent-ils prescrire le même médicament ?
  - [ ] Oui
  - [ ] Non

---
*Page 2/8*
