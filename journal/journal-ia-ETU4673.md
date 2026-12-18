# Journal IA : ETU4673

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAKOTONDRAVAO Sitraka Adriano
- **Numéro d'étudiant** : ETU4673

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18| Claude | Écrire R3 (délai de 2 jours) et R4 (couverts déjà réservés jour par jour, max 120) | **Gardée.** La requête utilise `SUM`, `COALESCE` et `statut = 'confirmee'`, avec une requête préparée. La boucle va jour par jour. | N1-15 à N1-24 : tous OK, surtout N1-22 (annulée non comptée) et N1-21 (un seul jour dépassé) | 2232227 |
| 2 | 2026-12-18 | GitHub Copilot | Corriger l'intégration R5-R7, préparer puis effectuer les jeux d'essai croisés N2-01 à N2-19 et compléter les réponses niveau 2 | **Gardée avec vérification.** Le montant est maintenant calculé et enregistré dans `public/index.php` ; les 19 essais ont été rejoués avec succès | N2-01 à N2-19 tous OK ; syntaxe PHP vérifiée ; `0.1 + 0.2 == 0.3` vaut `false` | 0cb4462 |
| 3 | 2026-12-18 | GitHub Copilot | Préparer T8 : vérifier les journaux, les tags et l'état du dépôt en ligne | **Modifiée.** Les journaux consignent que T8 n'est pas commité, conformément à la demande ; aucune relecture personnelle n'est inventée | Vérification du dépôt en ligne et des tags `niveau-1` et `niveau-2` ; hashes de T7 recoupés avec l'historique | Non commité (à la demande) |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
