<?php

namespace App\Helpers;

use Symfony\Component\Intl\Countries;

class CountryHelper
{
    /**
     * Pour le formulaire (Select) : Nom + Drapeau (Optionnel selon besoin)
     */
    public static function getListWithFlags(): array
    {
        $countries = Countries::getNames('en');
        $options = [];
        foreach ($countries as $code => $name) {
            $flag = self::getFlag($code);
            $options[$code] = "{$flag} {$name}";
        }
        return $options;
    }

    /**
     * Pour la MemberTable : Nom uniquement
     */
    public static function getNameOnly(?string $code): string
    {
        if (!$code) return '—';
        return Countries::getName($code, 'en') ?? $code;
    }

    /**
     * Pour la Présence : Drapeau uniquement (ou Drapeau + Nom)
     */
    public static function getFlag(?string $code): string
    {
        if (!$code) return '';
        return mb_chr(ord($code[0]) + 127397) . mb_chr(ord($code[1]) + 127397);
    }
}
