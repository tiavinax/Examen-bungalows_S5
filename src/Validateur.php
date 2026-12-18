<?php
declare(strict_types=1);

namespace Bungalows;

final class Validateur
{
    /** @param array<string, mixed> $demande
     *  @return list<string>
     */
    public static function valider(array $demande, string $jour): array
    {
        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');

        // Une demande avec date invalide ne reçoit que le refus de date.
        if (!self::datesValides($arrivee, $depart, $jour)) {
            return ['Dates invalides ou séjour incorrect.'];
        }

        return self::validerSejour($demande);
    }

    public static function datesValides(string $arrivee, string $depart, string $jour): bool
    {
        // lire() exige une vraie date exactement au format AAAA-MM-JJ.
        if (Dates::lire($arrivee) === null
            || Dates::lire($depart) === null
            || Dates::lire($jour) === null
        ) {
            return false;
        }

        // Les chaînes ISO normalisées se comparent chronologiquement.
        return $arrivee >= $jour && $depart > $arrivee;
    }

    /** @param array<string, mixed> $demande
     *  @return list<string>
     */
    public static function validerSejour(array $demande): array
    {
        $erreurs = [];
        $arrivee = (string) $demande['arrivee'];
        $depart = (string) $demande['depart'];
        $adultes = filter_var($demande['adultes'] ?? null, FILTER_VALIDATE_INT);
        $enfants = filter_var($demande['enfants'] ?? null, FILTER_VALIDATE_INT);
        $capacite = filter_var($demande['capacite'] ?? null, FILTER_VALIDATE_INT);

        if ($adultes === false || $adultes === null || $adultes < 1) {
            $erreurs[] = 'Au moins un adulte est obligatoire.';
        }

        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        if ($enfants === false || $enfants === null || $enfants < 0) {
            $erreurs[] = 'Le nombre d’enfants est invalide.';
        }

        if ($adultes !== false && $adultes !== null && $adultes >= 0
            && $enfants !== false && $enfants !== null && $enfants >= 0
            && $capacite !== false && $capacite !== null && $capacite > 0
        ) {
            // Deux enfants occupent une place ; un enfant seul arrondit au-dessus.
            $placesOccupees = $adultes + intdiv($enfants + 1, 2);
            if ($placesOccupees > $capacite) {
                $erreurs[] = 'La capacité du bungalow est dépassée.';
            }
        }

        return $erreurs;
    }
}
