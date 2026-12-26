<!-- NAV_BAR -->
> [🏠 README](../README.md) · [📄 PDF](./bac-theorique-2015-controle-bd.pdf) · [✅ Corrigé](./bac-theorique-2015-controle-bd-corrige.pdf) · [⬅️ 2015 Principale](../2015/bac-theorique-2015-bd.md) · [2016 Principale ➡️](../2016/bac-theorique-2016-bd.md)
<!-- /NAV_BAR -->

<!-- Page 1/8 -->

| RÉPUBLIQUE TUNISIENNE<br>MINISTÈRE DE L'ÉDUCATION<br>EXAMEN DU BACCALAURÉAT<br>SESSION 2015 | Épreuve : **Bases de Données** |
| :--- | :--- |
| | Durée : **2 h** |
| | Coefficient : **1,5** |
| Section : **Sciences de l'informatique** | **Session de contrôle** |

*Le sujet comporte 8 pages numérotées de 1/8 à 8/8.*
*Les réponses doivent être rédigées sur ces mêmes feuilles qui doivent être remises à la fin de l'épreuve.*

---

## Exercice 1 : (5 points)

Le propriétaire d'une grande pharmacie souhaite installer une application développée autour d'une base de données. Cette application permet de gérer les ventes et les stocks des médicaments, des produits cosmétiques et parapharmaceutiques. Afin d'assurer une bonne exploitation et sécurisation des données entre les différents agents de la pharmacie, le propriétaire vous demande de l'aider à la mettre en place.

**1)** Après avoir consulté les applications disponibles sur le marché, le propriétaire a remarqué que quelques-unes utilisent le mode *« Monoposte »* et d'autres utilisent le mode *« Client/Serveur »*.

- **a)** Quel mode choisissez-vous ?
- **b)** Définissez ce mode :

**2)** Une fois l'application est installée avec succès et lors de la démonstration de ses différentes fonctionnalités, on a constaté les deux interfaces suivantes. Donner le nom et la définition de chaque interface.

### Interface 1

> **Fenêtre : `Pharmacie - [Medicament]`**
>
> **Gestion des Médicaments**
>
> - Code médicament : `[          ]` &emsp; Désignation : `[          ]`
> - Prix : `[          ]` DT &emsp; Quantité : `[          ]`
> - Code fournisseur : `[   ▾]` `[ Nouveau ]` &emsp; Nom fournisseur : `[          ]`
> - Boutons : `[ Liste médicaments ]` `[ Ajouter ]` `[ Modifier ]` `[ Supprimer ]`

- Nom : ........................................................................
- Définition : ........................................................................

---
*Page 1/8*

<!-- Page 2/8 -->

### Interface 2

> **Fenêtre : `Pharmacie - [Stock]`**
>
> **FICHE DE STOCK MEDICAMENT**
> **Année : 2015**
>
> - **Mois : 1**
> - **Code Medicament :** 3006203
> - **Designation :** Amoxycilline &emsp; **Dosage :** 250 mg &emsp; **Stock d'alerte :** 1500 &emsp; **Stock maximum :** 2000
>
> | Date | Code | Entrées | Prix Unitaire | Prix Entrees | Sortie | Valeur Sortie | Stock restant | Valeur stock |
> | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
> | | | | | | | | | |
>
> *(Barre d'outils aperçu : `1 of 1`, navigation, `Convert`, impression, `Close`, `3 of 3`, `Total 3`, `100%`)*

- Nom : ........................................................................
- Définition : ........................................................................

**3)** Après avoir implémenté la base de données, le propriétaire de la pharmacie souhaite étudier les risques possibles pour garantir sa sécurité.
Compléter le tableau suivant par le mécanisme de sécurité approprié pour chaque risque prévu.

| Risque prévu | Mécanisme de sécurité |
| :--- | :--- |
| Tout le contenu de la base de données est accessible à tous les utilisateurs. | |
| Les utilisateurs se connectent à la base de données sans identifiants. | |
| Un utilisateur provoque une perte de données suite à une mauvaise manipulation. | |

---
*Page 2/8*
