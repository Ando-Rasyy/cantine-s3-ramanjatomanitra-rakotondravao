# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAMANJATOMANITRA Ando Heritiana | ETU4807 | Ando-Rasyy|
| Étudiant B | RAKOTONDRAVAO Sitraka Adriano | ETU4673 |sitrakaAdriano|

Adresse du dépôt public :(https://github.com/Ando-Rasyy/cantine-s3-ramanjatomanitra-rakotondravao.git)

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions


- Chaque groupe de règles a son propre fichier dans `src/` pour éviter les conflits Git :
  - `src/Dates.php` : vérifier qu'une date existe, calculer l'écart en jours ;
  - `src/Validation.php` : R1 et R2 ;
  - `src/Disponibilite.php` : R3 et R4 ;
  - `public/index.php` : les routes `POST /reserver` et `POST /annuler/@id` seulement lisent le formulaire, appellent les règles et affichent le message.
- Chaque règle renvoie un message d'erreur qui commence par son numéro, ou `null` si tout va bien. Les règles sont appelées dans l'ordre R1, R2, R3, R4 et on s'arrête au premier refus.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur se contournent facilement : on peut modifier la page, envoyer une requête sans passer par le formulaire, ou un vieux navigateur peut ne pas les appliquer. Le serveur ne doit jamais faire confiance à ce qu'il reçoit. Ici, de toute façon, les champs sont en texte libre, donc c'est notre code PHP qui doit tout vérifier.
2. Elle est appliquée dans la requête de `Disponibilite::dejaReserves()` (fichier `src/Disponibilite.php`), avec `statut = 'confirmee'`. Si on l'oubliait, Mme Hanta verrait des demandes refusées à tort parce que des places déjà libérées compteraient encore (par exemple le cas N1-22 : 80 + 40 = 120 serait refusé).
3. Avec un ordre fixe, le résultat est toujours le même et prévisible : le client corrige une erreur à la fois, et on peut tester chaque règle. Exemple : nom vide **et** date de fin avant le début. Les deux règles R1 et R2 sont violées, mais seul « R1 : ... » s'affiche, car R1 est vérifiée en premier.


### Niveau 2

1. On garde l'argent en entiers en Ariary pour éviter les erreurs d'arrondi des nombres à virgule. Dans PHP, `0.1 + 0.2 == 0.3` vaut `false` : les flottants représentent les décimales avec une approximation, alors que les calculs des montants doivent être exacts. Les entiers permettent aussi des divisions exactes et des arrondis contrôlés.
2. Marquer une réservation « annulée » conserve son historique au lieu de supprimer la ligne. On perdrait notamment son montant d'origine, sa date de début et de fin, son client/menu/couverts, ainsi que la date d'annulation et le remboursement.
3. Passer la date du jour en paramètre rend les tests déterministes : on peut rejouer exactement les limites 7, 6, 3, 2 jours et le jour commencé, sans dépendre de la date réelle du serveur. Cela permet aussi de tester plusieurs dates à volonté sur la même base.
