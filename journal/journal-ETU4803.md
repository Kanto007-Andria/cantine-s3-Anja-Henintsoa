# Journal de travail : ETU4803

- **Nom et prénom** : Ravaoarisoa Ranjanoro
- **Numéro d'étudiant** : ETU4803
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Kanto007-Andria/cantine-s3-Anja-Henintsoa.git
- **Binôme** : Andrianandrasana Henintsoa Kanto Maeva (ETU5074)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:40 | Acceptation de l'invitation sur GitHub, clonage du dépôt et installation locale (`composer install`, `php bin/init-db.php`) | 54fc875 | Page d'accueil affichée avec les 10 réservations de démonstration | Synchronisation confirmée avec ETU5074 |
| 2026-12-18 15:35 | T4 (partie 1) : `git pull` et relecture du code de ETU5074 (`T1`, `T2` : R1 et R2) | 48b6e57 | N1-01 à N1-14 (vérification de la validation du nom, des couverts et du 30 février) | J'ai relu `public/index.php` et `src/ReglesGestion.php` : les contrôles R1 et R2 sont bien exécutés dans l'ordre avant insertion |
| 2026-12-18 15:45 | T3 : implémentation de R3 (délai minimum de 2 jours) et R4 (capacité max de 120 couverts par jour sur les réservations confirmées) et pose du tag `niveau-1` | <hash-T3> | N1-15 à N1-24 (dont N1-18 à 120 couverts, N1-21 sur 3 jours et N1-22 avec réservation annulée) | Relu par ETU5074 : vérification que `WHERE statut = 'confirmee'` exclut bien les réservations annulées et que chaque jour de la période est testé |
| 2026-12-18 15:55 | T5 : calcul du montant en Ariary entiers (`calculerMontant` dans `src/ReglesGestion.php` pour R5, R6 et R7) et mise à jour de `POST /reserver`, pose du tag `niveau-2` | <hash-T5> | N2-01 à N2-09 (majoration express 10 %, remise grand groupe ≥ 100 repas, arrondi à la centaine supérieure) | Relu par ETU5074 : vérification de l'ordre base → majoration → remise → arrondi et de l'utilisation exclusive de `intdiv()` |
| 2026-12-18 16:00 | T7 : tests croisés sur l'annulation (`T6` : R8) codée par ETU5074 | — | N2-10 à N2-19 (remboursements 100 %, 50 %, 0 % et refus si déjà commencée/annulée) | J'ai vérifié le code de `POST /annuler/@id` : les bornes `>= 7` et `>= 3` et la conservation de la ligne en base sont conformes |
| 2026-12-18 16:08 | T8 : finalisation des journaux et vérification du dépôt public | — | Ensemble des 43 cas (N1-01 à N1-24 et N2-01 à N2-19) | Dépôt public vérifié avec ETU5074 : présence des tags `niveau-1` et `niveau-2` et des 4 fichiers dans `journal/` |

## Difficultés rencontrées

- **Vérification jour par jour de la capacité (R4)** : Il fallait s'assurer que le dépassement d'un seul jour dans une période de plusieurs jours (comme dans le cas N1-21) suffise à bloquer toute la réservation, sans compter les réservations annulées (cas N1-22). Solution : boucle `while ($jour <= $fin)` avec requête SQL filtrée par `statut = 'confirmee'`.
- **Arrondi à la centaine d'Ariary supérieure sans flottants (R7)** : Éviter `ceil()` et les nombres à virgule tout en laissant intacts les montants déjà multiples de 100 (comme `5 000 Ar` dans N2-05). Solution : calcul du modulo `$reste = $montant % 100` et ajout de `(100 - $reste)` uniquement lorsque `$reste !== 0`.

## Apprentissages

- J'ai compris pourquoi les calculs financiers doivent être réalisés en entiers (`intdiv` et modulo `%`) dans un ordre strict (majoration avant remise, puis arrondi final) pour garantir l'exactitude des montants au centime/Ariary près.
- Le travail en binôme sur Git avec `git pull` avant chaque tâche et la relecture croisée permettent de détecter rapidement d'éventuels oublis sur les cas limites.