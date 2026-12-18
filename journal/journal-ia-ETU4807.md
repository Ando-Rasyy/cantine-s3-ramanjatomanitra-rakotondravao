# Journal IA : ETU4807

- **Nom et prénom** : RAMANJATOMANITRA Ando Heritiana
- **Numéro d'étudiant** : ETU4807

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Aide pour écrire la route `POST /reserver` avec Flight : lire le formulaire et réafficher la page avec un message | **Gardée.** C'est la méthode de l'aide-mémoire (`Flight::request()->data->getData()`). J'ai gardé `date_jour` du formulaire, pas de `date()`. | Essai à la main dans le navigateur : la réservation apparaît dans la liste | fae30b9 |
| 2 | 2026-12-18 | Claude | Écrire la validation de R1 et R2 (nom, couverts, menu, dates, 5 jours au plus) | **Modifiée.** J'ai mis les messages avec le numéro de règle, et vérifié que les couverts ne contiennent que des chiffres avant de les convertir (sinon « 12,5 » devenait 12). | Cas N1-01 à N1-14 avec le script de test, tous OK | fae30b9 |
| 3 | 2026-12-18 | GitHub Copilot | Préparer T8 : vérifier les journaux, les tags et l'état du dépôt en ligne | **Modifiée.** Les journaux consignent que T8 n'est pas commité, conformément à la demande ; aucune relecture personnelle n'est inventée | Vérification du dépôt en ligne et des tags `niveau-1` et `niveau-2` ; hashes de T7 recoupés avec l'historique | Non commité (à la demande) |



**Demande formulée :**

> « j'ai un projet a commencer , et le meme projet deja fini avec ses commits , ce que je veux faire c'est que tu apportes les modification au projet vierge pour la premiere commit (en precisant quel etudiant a fait le commit et quel est le message de commit) (tu n'a pas acces a git mais tu fait juste la modification , on utilise git nous meme) »

Après clarification, le périmètre choisi était le premier commit de développement T1 (`POST /reserver`), et non le commit initial « Projet de départ » qui ne contient aucun changement de code.

## Bilan personnel

- **Réponse de l'IA trouvée fausse ou incomplète, et comment je l'ai vu :** à compléter par l'étudiant après sa revue. Point à vérifier : T1 n'inclut pas les validations R1 à R4 ; elles doivent être réalisées dans les tâches prévues.
- **Partie de mon code que je sais expliquer sans l'aide de l'IA :** à compléter par l'étudiant avec ses propres mots après relecture de `public/index.php`.

> Le hash ne peut être renseigné qu'après le commit Git réel. L'étudiant doit vérifier cette entrée, la compléter et être capable d'expliquer le code.
