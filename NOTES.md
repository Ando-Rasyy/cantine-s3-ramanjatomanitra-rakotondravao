# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAMANJATOMANITRA Ando Heritiana | ETU4807 | à compléter |
| Étudiant B | RAKOTONDRAVAO Sitraka Adriano | ETU4673 | à compléter |

Adresse du dépôt public : à compléter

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

Pour T1, la route `POST /reserver` est ajoutée dans `public/index.php`. Elle lit les champs du formulaire, fait un `INSERT` préparé dans `reservations`, enregistre le montant à `0` et le statut `confirmee`, puis réaffiche la page avec un message de succès. La date de réservation vient du champ `date_jour` ; l'horloge du serveur n'est pas utilisée.

Pour T2, `src/Validation.php` contrôle R1 (nom, couverts et menu) puis R2 (dates valides, ordre et durée maximale de cinq jours). `src/Dates.php` vérifie les dates réelles au format `AAAA-MM-JJ` et calcule l'écart entre deux dates. La route appelle les contrôles dans cet ordre et n'insère rien en cas de refus ; les valeurs saisies sont conservées dans le formulaire.

R3 et R4 ne sont pas encore implémentées à cette étape. Le nom de compte Git et le hash du commit restent à renseigner après la création du commit par l'étudiant.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés ou ne pas être appliqués par un client qui envoie directement une requête. Le serveur doit donc vérifier lui-même toutes les valeurs reçues. T2 applique R1 et R2 en PHP ; R3 et R4 restent à faire.
2. R4 n'est pas encore implémentée à T2. Elle devra compter uniquement les réservations confirmées ; sinon les réservations annulées bloqueraient à tort des places déjà libérées.
3. Un ordre fixe rend les refus prévisibles et permet de n'afficher que la première erreur. Par exemple, si le nom est vide et la période dépasse cinq jours, R1 s'affiche avant R2, car la route appelle les validations dans cet ordre.

### Niveau 2

À compléter après les tâches T5 à T7, qui ajoutent le calcul du prix et les annulations.
