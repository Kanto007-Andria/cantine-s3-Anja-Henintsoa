




# Journal de travail : ETU5074

- **Nom et prénom** : Andrianandrasana Henintsoa Kanto Maeva
- **Numéro d'étudiant** : ETU5074
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Kanto007-Andria/cantine-s3-Anja-Henintsoa.git
- **Binôme** : Ravaoarisoa Ranjanoro (ETU4803)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:30 | Création du dépôt public, invitation collaborateur et premier commit « Projet de départ » | 54fc875 | Page d'accueil affichée avec les 10 réservations de démonstration | Ravaoarisoa Ranjanoro (ETU4803) a cloné le dépôt et vérifié que la page d'accueil s'affiche correctement |
| 2026-12-18 15:00 | T1 : route `POST /reserver`, lecture du formulaire et insertion avec `montant = 0` | 48b6e57 | N1-09, N1-17 (vérification de l'ajout en base et du message de succès) | Relu par ETU4803 : utilisation confirmée de `date_jour` du formulaire et de requêtes préparées PDO |
| 2026-12-18 15:15 | T2 : validation R1 (client, couverts, menu) et R2 (dates `AAAA-MM-JJ`, durée ≤ 5 jours) dans `src/ReglesGestion.php` et `public/index.php` | <hash-T2> | N1-01 à N1-14 (tous les cas limites R1 et R2 validés, notamment `2026-02-30` et 5 jours) | Relu par ETU4803 : vérification des cas limites `50`/`51` couverts et `2026-02-30` |
| 2026-12-18 15:30 | T6 : route `POST /annuler/@id` et règle R8 (paliers 100 %, 50 %, 0 %, refus si déjà commencée/annulée/inconnue) | <hash-T6> | N2-10 à N2-19 (tous les paliers de remboursement et les refus vérifiés) | Relu par ETU4803 : vérification que la ligne reste en base avec `statut = 'annulee'` et que `intdiv()` est utilisé |
| 2026-12-18 15:50 | T4 & T7 : relecture croisée du code de ETU4803 (T3 : R3/R4 et T5 : R5/R6/R7) | <hash-T3> | N1-15 à N1-24 et N2-01 à N2-09 (tous validés) | J'ai relu le code de ETU4803 : filtre `statut = 'confirmee'` présent dans R4 et arrondi à la centaine supérieure exact dans R7 |
| 2026-12-18 16:05 | T8 : rédaction des journaux, réponses dans `NOTES.md`, vérification finale | — | Ensemble des 43 cas (N1-01 à N1-24 et N2-01 à N2-19) | Dépôt public vérifié avec ETU4803 (tags `niveau-1` et `niveau-2` et 4 fichiers dans `journal/`) |

## Difficultés rencontrées

- **Authentification GitHub lors du premier `git push`** : GitHub refuse le mot de passe du compte en ligne de commande. Solution : création d'un Personal Access Token (`repo`) et utilisation de GitHub Desktop pour synchroniser plus facilement les commits et les tags.
- **Validation stricte des dates (`N1-11`)** : `DateTimeImmutable::createFromFormat('!Y-m-d', '2026-02-30')` peut convertir une date inexistante en date de mars si l'on ne vérifie pas les alertes. Solution : utilisation de `DateTimeImmutable::getLastErrors()` combinée à une expression régulière `/^\d{4}-\d{2}-\d{2}$/` dans `ReglesGestion::dateValide()`.

## Apprentissages

- L'importance de tester systématiquement les valeurs limites (comme le 30 février, 50 vs 51 couverts, ou l'écart négatif à l'annulation) et de toujours valider les données côté serveur en PHP même si un formulaire HTML est fourni.
- La gestion collaborative sur Git en binôme : découper les tâches par responsabilité (`T1`, `T2`, `T6` pour A et `T3`, `T5` pour B) et faire `git pull` avant chaque modification évite les conflits de fusion.

