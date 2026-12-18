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
| 2026-12-18 15:20| T3 : R3 (délai de 2 jours) et R4 (disponibilité jour par jour), fichier `src/Disponibilite.php` | 2232227 | N1-15 à N1-24 testés après le push de Ando (route et R1/R2 déjà là) | À relire par Ando |

## Difficultés rencontrées

- **Réservations annulées dans R4.** Il faut mettre `statut = 'confirmee'` dans la requête qui additionne les couverts, sinon les places des réservations annulées restent prises. Le cas N1-22 (80 + 40 = 120) sert à vérifier ça.
- **Un jour à la fois dans R4.** On ne peut pas comparer toute la période d'un coup : il faut faire une boucle jour par jour (avec `modify('+1 day')`), car un seul jour trop plein suffit à refuser (cas N1-21).

## Apprentissages
(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
