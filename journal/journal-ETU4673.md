# Journal de travail : ETU4673

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** :RAKOTONDRAVAO Sitraka Adriano 
- **Numéro d'étudiant** : ETU4673
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Ando-Rasyy/cantine-s3-ramanjatomanitra-rakotondravao.git
- **Binôme** : RAMANJATOMANITRA Ando Heritiana (ETU4807)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 15:20| T3 : R3 (délai de 2 jours) et R4 (disponibilité jour par jour), fichier `src/Disponibilite.php` | 64aa750 | N1-15 à N1-24 testés après le push de Ando (route et R1/R2 déjà là) | RAMANJATOMANITRA Ando Heritiana (ETU4807) : code relu ; R3 (délai de deux jours) et R4 (vérification jour par jour) sont conformes |
| 2026-12-18 15:40 | T4 : jeux d'essai croisés du niveau 1 | 64aa750 | J'ai testé les tâches T1/T2 de RAMANJATOMANITRA Ando (N1-01 à N1-14) avec le script `tests/jeux-essai.php` ; Les trois questions de réflexion du niveau 1 sont répondues dans `NOTES.md` | RAMANJATOMANITRA Ando Heritiana (ETU4807) : tâche relue ; les essais N1-01 à N1-14 sont bien rapportés et les trois réponses du niveau 1 sont présentes dans `NOTES.md` |
| 2026-12-18 16:10 | T5 : calcul du montant R5, R6, R7 dans une fonction à part (`src/Tarif.php`), enregistrement et message avec le montant | fe43ae3 | N2-01 à N2-09 : tous OK | |
| 2026-12-18 17:00 | T7 : jeux d'essai croisés du niveau 2, corrections R5-R7 et réponses aux questions | 0cb4462 | N2-01 à N2-19 : tous OK ; contrôle supplémentaire `0.1 + 0.2 == 0.3` = `false` | Test croisé avec RAMANJATOMANITRA Ando Heritiana (ETU4807) : code et résultats niveau 2 vérifiés |
| 2026-12-18 17:10 | T8 : mise à jour des journaux, création locale des étiquettes `niveau-1` et `niveau-2`, vérification du dépôt en ligne | Non commité (à la demande) | N2-01 à N2-19 : résultats consignés en T7 ; dépôt public accessible ; tags à pousser par l'étudiant | Relecture croisée des journaux à confirmer par le binôme |


## Difficultés rencontrées

- **Réservations annulées dans R4.** Il faut mettre `statut = 'confirmee'` dans la requête qui additionne les couverts, sinon les places des réservations annulées restent prises. Le cas N1-22 (80 + 40 = 120) sert à vérifier ça.
- **Un jour à la fois dans R4.** On ne peut pas comparer toute la période d'un coup : il faut faire une boucle jour par jour (avec `modify('+1 day')`), car un seul jour trop plein suffit à refuser (cas N1-21).
- **Arrondi.** `intdiv($montant, 100) * 100` arrondit vers le bas (4 950 donne 4 900). Pour arrondir vers le haut j'utilise `intdiv($montant + 99, 100) * 100` et je l'ai vérifié sur 4 950, 5 000 et 5 001.


## Apprentissages
(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
J'ai compris qu'une règle doit être testée avec ses limites exactes et intégrée dans le flux réel, pas seulement isolée dans sa fonction. J'ai aussi vérifié qu'un montant doit rester entier et que l'annulation conserve les données nécessaires à l'historique.
