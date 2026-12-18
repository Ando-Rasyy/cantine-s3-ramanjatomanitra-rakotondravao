# Journal de travail : ETU4807

- **Nom et prénom** : RAMANJATOMANITRA Ando Heritiana
- **Numéro d'étudiant** : ETU4807
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Ando-Rasyy/cantine-s3-ramanjatomanitra-rakotondravao.git
- **Binôme** : RAKOTONDRAVAO Sitraka Adriano (ETU4673)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:00 | Dépôt public créé, premier commit « Projet de départ » (fichiers du kit sans changement) | 9453b0e | Page d'accueil affichée | Sitraka a cloné le dépôt et a la même page avec les 10 réservations |
| 2026-12-18 14:30 | T1 : route `POST /reserver`, on lit le formulaire, on enregistre avec montant 0, message de résultat | 496b014 | Un essai à la main (Rakoto, 20 couverts, 2026-04-10) : la réservation n° 11 apparaît dans la liste | À relire par Sitraka |

## Difficultés rencontrées

- L'installation des dépendances et la création de la base étaient nécessaires avant de tester la route. Le test a confirmé l'insertion, mais les validations R1 à R4 ne font pas encore partie de T1.

## Apprentissages

La route récupère les valeurs envoyées par le formulaire, puis utilise une requête préparée pour créer la réservation. À T1, le montant reste à zéro ; les règles de validation et le calcul du prix sont prévus dans les tâches suivantes.

> Entrée préparée à partir des modifications et du test effectués avec l'assistant. L'étudiant doit confirmer l'attribution, effectuer la relecture croisée et renseigner le hash réel après avoir créé son commit.
