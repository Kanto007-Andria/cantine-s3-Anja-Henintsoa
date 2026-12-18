

# Journal IA : ETU5074

- **Nom et prénom** : Andrianandrasana Henintsoa Kanto Maeva
- **Numéro d'étudiant** : ETU5074

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:30 | Gemini | Aide pas à pas pour initialiser le dépôt Git, gérer le blocage d'authentification GitHub et pousser le projet de départ | **Gardée.** Utilisation des commandes `git init`, `git branch -M main`, création d'un Personal Access Token et synchronisation via GitHub Desktop. | Vérification sur GitHub en ligne que tous les fichiers du kit (sans `vendor/` ni `.db`) sont présents dans le premier commit | 54fc875 |
| 2 | 2026-12-18 15:00 | Gemini | Structure de la route `POST /reserver` dans Flight PHP avec insertion PDO en base SQLite | **Gardée.** Utilisation de `Flight::request()->data->getData()`, requête préparée `INSERT INTO reservations` et réaffichage via `Flight::render('accueil', ...)`. | Test dans le navigateur sur le cas N1-09 : la réservation s'ajoute bien dans le tableau | 48b6e57 |
| 3 | 2026-12-18 15:15 | Gemini | Méthode PHP de validation stricte des dates `AAAA-MM-JJ` et contrôle des règles R1 et R2 | **Modifiée.** Ajout de la classe `App\ReglesGestion` avec vérification par regex et `DateTimeImmutable::getLastErrors()` pour bloquer les dates inexistantes. | Exécution des jeux d'essai N1-01 à N1-14 (notamment N1-02 espaces, N1-07 virgule et N1-11 `2026-02-30`) | <hash-T2> |
| 4 | 2026-12-18 15:30 | Gemini | Implémentation de la route `POST /annuler/@id` et calcul du remboursement par paliers (R8) en division entière | **Gardée.** Utilisation de `$jourReference->diff($debut)->format('%r%a')`, paliers `>= 7` (100 %), `>= 3` (50 %), sinon 0 %, et `UPDATE` du statut sans suppression. | Exécution des jeux d'essai N2-10 à N2-19 dans le navigateur (dont N2-14 avec date `2026-03-06` et N2-17 refusé) | <hash-T6> |

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu** : Lors de la mise en place initiale du dépôt Git, la commande proposée incluait `vendor/` et la base SQLite car `composer install` avait déjà été lancé localement. Je l'ai repéré dans l'aperçu du terminal et j'ai veillé à ce que seuls les fichiers sources soient suivis conformément aux consignes du TP.
- **Une partie de mon code que je sais expliquer sans l'aide de l'IA** : La route `POST /annuler/@id` (règle R8) : je sais expliquer comment l'écart signé (`%r%a`) entre `date_jour` et `date_debut` détermine le refus (`< 0`) ou le pourcentage de remboursement (`100 %`, `50 %`, `0 %`), et pourquoi on utilise `intdiv($montant * $pourcentage, 100)` et un `UPDATE` plutôt qu'un `DELETE`.
