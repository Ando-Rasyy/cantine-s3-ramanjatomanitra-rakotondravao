# Journal de travail : ETU4807

- **Nom et prénom** : RAMANJATOMANITRA Ando Heritiana
- **Numéro d'étudiant** : ETU4807
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Ando-Rasyy/cantine-s3-ramanjatomanitra-rakotondravao.git
- **Binôme** : RAKOTONDRAVAO Sitraka Adriano (ETU4673)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:00 | Dépôt public créé, premier commit « Projet de départ » (fichiers du kit sans changement) | 0c899c4 | Page d'accueil affichée | Sitraka a cloné le dépôt et a la même page avec les 10 réservations |
| 2026-12-18 14:30 | T1 : route `POST /reserver`, on lit le formulaire, on enregistre avec montant 0, message de résultat | fae30b9 | Un essai à la main (Rakoto, 20 couverts, 2026-04-10) : la réservation n° 11 apparaît dans la liste |  |
| 2026-12-18 14:50 | T2 : validations R1 et R2 dans `src/Validation.php`, contrôle des dates dans `src/Dates.php` et branchement dans `public/index.php` | fec1cb5 | N1-01 à N1-14 vérifiés par un test ciblé ; essais HTTP : priorité à R1 si R1 et R2 échouent, refus R2 pour dates inversées ; aucune insertion dans les deux cas |  RAKOTONDRAVAO  Sitraka Adriano(ETU4673) : code relu ; R1 est appliqué avant R2, les textes numériques sont vérifiés avant conversion, et les dates sont contrôlées au format/existence puis dans l'ordre ; aucune réservation n'est insérée en cas d'erreur |
| 2026-12-18 15:50 | T4 : script de test `tests/jeux-essai.php` et réponses du niveau 1 dans `NOTES.md`. J'ai testé le code de Sitraka (R3 et R4) | 1a64b43 | N1-15 à N1-24 : tous OK. Aussi N1-01 à N1-14 : les 24 cas du niveau 1 sont OK | Étiquette `niveau-1` posée sur ce commit |
| 2026-12-18 16:35 | T6 : route `POST /annuler/@id` et règle R8 (3 paliers, statut `annulee`, 3 cas de refus), dans `public/index.php` | bbde4c4 | N2-10 à N2-19 : résultats vérifiés ; le texte du test a été corrigé en T7 | |
| 2026-12-18 16:55 | T7 : jeux d'essai du niveau 2, j'ai testé le code de Sitraka (R5, R6, R7) | 8d6e82a | N2-01 à N2-09 : tous OK | Le script teste le code de Sitraka |
| 2026-12-18 17:10 | T8 : mise à jour des journaux, création locale des étiquettes `niveau-1` et `niveau-2`, vérification du dépôt en ligne | Non commité (à la demande) | N2-01 à N2-19 : résultats consignés en T7 ; dépôt public accessible ; tags à pousser par l'étudiant | Relecture croisée des journaux à confirmer par le binôme |




## Difficultés rencontrées

- L'installation des dépendances et la création de la base étaient nécessaires avant de tester la route. Le test a confirmé l'insertion, mais les validations R1 à R4 ne font pas encore partie de T1.
- Pour R1, convertir directement le texte des couverts en entier risquerait de transformer des entrées comme `12,5` ou `abc` avant de les refuser. T2 vérifie d'abord que le texte ne contient que des chiffres.
- `DateTime::createFromFormat` peut normaliser une date inexistante comme `2026-02-30`. T2 compare donc la date reformattée au texte d'origine.


## Apprentissages

La route récupère les valeurs envoyées par le formulaire, puis utilise une requête préparée pour créer la réservation. À T1, le montant reste à zéro ; les règles de validation et le calcul du prix sont prévus dans les tâches suivantes.

> Entrée préparée à partir des modifications et du test effectués avec l'assistant. L'étudiant doit confirmer l'attribution, effectuer la relecture croisée et renseigner le hash réel après avoir créé son commit.
