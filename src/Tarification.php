<?php
declare(strict_types=1);
namespace Bungalows;

use DateTimeImmutable;

final class Tarification
{
    public static function coefficientSaison(string $nuit): int
    {
        $md = substr($nuit, 5);
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        return 100;
    }

    public static function coefficientWeekEnd(string $nuit): int
    {
        $jour = (int) (new DateTimeImmutable($nuit))->format('N');
        return ($jour === 5 || $jour === 6) ? 120 : 100;
    }

    public static function coefficientNuit(string $nuit): int
    {
        return self::coefficientSaison($nuit);
    }

    public static function prixNuit(int $base, string $nuit): int
    {
        $numerateur = $base * self::coefficientSaison($nuit) * self::coefficientWeekEnd($nuit);
        return intdiv($numerateur + 5000, 10000);
    }

    /** @return array{nuits:list<string>,detail:list<array{0:string,1:int}>,sous_total:int,haute_saison:bool} */
    public static function decompte(int $base, string $arrivee, string $depart): array
    {
        $nuits = Dates::nuits($arrivee, $depart);
        $detail = [];
        $sousTotal = 0;
        $haute = false;
        foreach ($nuits as $nuit) {
            $prix = self::prixNuit($base, $nuit);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
            $haute = $haute || self::coefficientSaison($nuit) === 150;
        }
        return ['nuits' => $nuits, 'detail' => $detail, 'sous_total' => $sousTotal, 'haute_saison' => $haute];
    }

    public static function minimumNuits(array $nuits): int
    {
        $noel = false;
        $haute = false;
        foreach ($nuits as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                $noel = true;
            }
            if (self::coefficientSaison($nuit) === 150) {
                $haute = true;
            }
        }
        return $noel ? 5 : ($haute ? 3 : 1);
    }

    /** @return list<string> */
    public static function verifierMinimum(string $arrivee, string $depart): array
    {
        $nuits = Dates::nuits($arrivee, $depart);
        $minimum = self::minimumNuits($nuits);
        if (count($nuits) < $minimum) {
            return ["Séjour trop court : minimum {$minimum} nuit(s)."];
        }
        return [];
    }
}
