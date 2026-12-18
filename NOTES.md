# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | Andrianandrasana Henintsoa Kanto Maeva | ETU5074 | Kanto007-Andria |
| Étudiant B | Ravaoarisoa Ranjanoro | ETU4803 | Anja4803 |

Adresse du dépôt public : https://github.com/Kanto007-Andria/cantine-s3-Anja-Henintsoa.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    \$donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    client = donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string \$id) {
    // \$id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
\$pdo = Database::connexion();

stmt = pdo->prepare('SELECT prix FROM menus WHERE code = :code');
\(stmt->execute([':code' =>\)menu]);
prix = stmt->fetchColumn();        // false si aucune ligne

stmt = pdo->prepare('SELECT * FROM reservations WHERE id = :id');
\(stmt->execute([':id' =>\)id]);
ligne = stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
\(a = new DateTime('2026-03-02');\)b = new DateTime('2026-03-10');
ecart = (int) a->diff(\$b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
d = DateTime::createFromFormat('!Y-m-d', texte);
valide = d !== false && d->format('Y-m-d') === texte;   // 2026-02-30 : faux

// Passer au jour suivant
\(jour = new DateTime('2026-03-10');\)jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
dixPourCent = intdiv(montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- **Répartition et architecture** : Les routes Flight (`GET /`, `POST /reserver`, `POST /annuler/@id`) et les contrôles de règles (R1 à R4 et R8) sont implémentés dans `public/index.php` dans l'ordre exact de l'énoncé.
- **Classe utilitaire `src/ReglesGestion.php`** : Nous avons isolé dans la classe `App\ReglesGestion` la validation stricte des dates (`dateValide()`) et le calcul financier en Ariary entiers (`calculerMontant()` pour R5, R6 et R7) afin de séparer la logique métier du routage.
- **Sécurité et intégrité** : Toutes les requêtes SQL utilisent `prepare()` et `execute()`. La date du jour provient exclusivement du paramètre `date_jour` du formulaire (jamais de lecture de l'horloge serveur), et les montants sont calculés uniquement en entiers avec `intdiv()` et `%`.

---

## Réponses aux questions de réflexion

### Niveau 1

1. **Pourquoi ne pas compter seulement sur les contrôles du navigateur ?**  
   Un utilisateur peut facilement contourner les contrôles HTML côté client (en modifiant le code de la page via l'inspecteur du navigateur ou en envoyant une requête HTTP directe avec un outil comme cURL). Seul un contrôle côté serveur en PHP garantit que des données invalides (nom vide, nombre négatif ou à virgule, date impossible) ne seront jamais enregistrées en base.

2. **Où est appliquée la règle sur les réservations annulées et que verrait Mme Hanta sans elle ?**  
   Cette règle est appliquée dans la requête SQL de la règle **R4** grâce à la condition `WHERE statut = 'confirmee'`. Si on l'oubliait, les couverts des réservations annulées resteraient comptés dans le total journalier : Mme Hanta verrait alors des messages d'erreur de capacité dépassée (`R4`) alors que la cuisine a en réalité assez de places disponibles.

3. **Pourquoi vérifier les règles dans un ordre fixe ? Exemple :**  
   Un ordre fixe permet d'afficher un message d'erreur clair et cohérent à la fois, et évite d'exécuter des calculs sur des données invalides (par exemple calculer un écart sur une date qui n'existe pas). Si l'on saisit un **client vide** (violation de **R1**) et une **date inexistante comme `2026-02-30`** (violation de **R2**), c'est la règle **R1** qui est vérifiée et affichée en premier.

### Niveau 2

1. **Pourquoi garde-t-on l'argent en entiers (Ariary) plutôt qu'en nombres à virgule (`0.1 + 0.2 == 0.3`) ?**  
   En PHP, l'expression `0.1 + 0.2 == 0.3` retourne `false` (faux), car en représentation binaire à virgule flottante (norme IEEE 754), `0.1 + 0.2` vaut en réalité `0.30000000000000004`. Manipuler l'argent uniquement avec des entiers (Ariary) et la division entière `intdiv()` élimine tout risque d'erreur d'arrondi financier.

2. **Pourquoi marquer la réservation « annulée » plutôt que de supprimer la ligne ?**  
   Conserver la ligne avec `statut = 'annulee'` permet de garder un historique comptable fiable et traçable. Si l'on supprimait la ligne avec un `DELETE`, on perdrait notamment le **montant initial de la réservation** (`montant`), le **montant remboursé** au client (`remboursement`) ainsi que la **date à laquelle l'annulation a eu lieu** (`date_annulation`).

3. **Pourquoi passer la date du jour en paramètre plutôt que de lire l'horloge du serveur ?**  
   Passer la date du jour en paramètre offre deux avantages majeurs pour les tests : cela rend tous les jeux d'essai **reproductibles** à l'identique quelle que soit la date réelle à laquelle on lance le programme, et cela permet de simuler facilement des dates futures ou passées (comme `2026-03-06` dans le cas `N2-14`) sans avoir à modifier l'horloge système du serveur.







    