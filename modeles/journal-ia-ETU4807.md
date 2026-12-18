# Journal IA : ETU4807

- **Nom et prénom** : RAMANJATOMANITRA Ando Heritiana
- **Numéro d'étudiant** : ETU4807

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Copilot SDK dans VS Code | Sur le projet vierge, appliquer la première tâche de développement, T1 : ajouter la route `POST /reserver` et indiquer l'étudiant responsable et le message de commit, sans utiliser Git | Gardée après vérification : la route lit le formulaire, enregistre avec montant 0 et statut `confirmee`, puis réaffiche la page. Les contrôles R1 à R4 ne sont pas inclus dans T1. | `php -l public/index.php`, puis essai POST local avec Rakoto / classique / 20 couverts / 2026-04-10 ; vérification de la réponse et de la ligne en base. Relecture par le binôme encore à faire. | À renseigner après le commit Git de l'étudiant |

**Demande formulée :**

> « j'ai un projet a commencer , et le meme projet deja fini avec ses commits , ce que je veux faire c'est que tu apportes les modification au projet vierge pour la premiere commit (en precisant quel etudiant a fait le commit et quel est le message de commit) (tu n'a pas acces a git mais tu fait juste la modification , on utilise git nous meme) »

Après clarification, le périmètre choisi était le premier commit de développement T1 (`POST /reserver`), et non le commit initial « Projet de départ » qui ne contient aucun changement de code.

## Bilan personnel

- **Réponse de l'IA trouvée fausse ou incomplète, et comment je l'ai vu :** à compléter par l'étudiant après sa revue. Point à vérifier : T1 n'inclut pas les validations R1 à R4 ; elles doivent être réalisées dans les tâches prévues.
- **Partie de mon code que je sais expliquer sans l'aide de l'IA :** à compléter par l'étudiant avec ses propres mots après relecture de `public/index.php`.

> Le hash ne peut être renseigné qu'après le commit Git réel. L'étudiant doit vérifier cette entrée, la compléter et être capable d'expliquer le code.
