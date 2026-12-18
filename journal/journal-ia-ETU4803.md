- **Nom et prénom** : Ravaoarisoa Ranjanoro
- **Numéro d'étudiant** : ETU4803

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 15:45 | Gemini | Logique PHP et SQL pour vérifier l'écart minimum de 2 jours (R3) et la disponibilité quotidienne de 120 couverts sur toute la période (R4) | **Gardée.** Utilisation de `$jourReference->diff($debut)->format('%r%a') < 2` et d'une boucle jour par jour avec `SELECT COALESCE(SUM(couverts), 0) ... WHERE statut = 'confirmee'`. | Tests dans le navigateur sur les cas N1-15 à N1-24 (notamment N1-18, N1-21 et N1-22) | <hash-T3> |
| 2 | 2026-12-18 15:55 | Gemini | Écriture de la méthode `calculerMontant()` en Ariary entiers (majoration express R5, remise grand groupe R6 et arrondi supérieur R7) | **Gardée.** Utilisation exclusive d'entiers avec `intdiv($montant * 10, 100)` et modulo `% 100` pour l'arrondi supérieur sans flottants. | Tests dans le navigateur sur les cas N2-01 à N2-09 (dont N2-05 à `5 000 Ar` et N2-09 à `467 800 Ar`) | <hash-T5> |

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu** : Certaines explications proposees sur l'arrondi superieur utilisaient une methode différente de celle finalement retenue dans mon code. J'ai vérifie le fichier `src/ReglesGestion.php` et adapté mon explication à l'implémentation réellement utilisée.

- **Une partie de mon code que je sais expliquer sans l'aide de l'IA** : La fonction `calculerMontant()` dans `src/ReglesGestion.php`. Je sais expliquer le calcul du prix de base (`$couverts * $nombreJours * $prixCouvert`), la majoration de 10 % lorsque le délai est compris entre 2 et 4 jours, la réduction de 10 % lorsque le nombre total de repas atteint 100, puis l'arrondi supérieur à la centaine avec `intdiv($montant + 99, 100) * 100`.
