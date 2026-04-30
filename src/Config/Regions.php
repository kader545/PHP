<?php
declare(strict_types=1);

namespace Foncier\Config;

final class Regions
{
    public const ALL = [
        'NIA' => ['nom' => 'Niamey',    'chef_lieu' => 'Niamey',    'tgi' => 'TGI de Niamey'],
        'ZDR' => ['nom' => 'Zinder',    'chef_lieu' => 'Zinder',    'tgi' => 'TGI de Zinder'],
        'MAR' => ['nom' => 'Maradi',    'chef_lieu' => 'Maradi',    'tgi' => 'TGI de Maradi'],
        'TAH' => ['nom' => 'Tahoua',    'chef_lieu' => 'Tahoua',    'tgi' => 'TGI de Tahoua'],
        'AGZ' => ['nom' => 'Agadez',    'chef_lieu' => 'Agadez',    'tgi' => "TGI d'Agadez"],
        'DOS' => ['nom' => 'Dosso',     'chef_lieu' => 'Dosso',     'tgi' => 'TGI de Dosso'],
        'TLW' => ['nom' => 'Tillaberi', 'chef_lieu' => 'Tillaberi', 'tgi' => 'TGI de Tillaberi'],
        'DIL' => ['nom' => 'Diffa',     'chef_lieu' => 'Diffa',     'tgi' => 'TGI de Diffa'],
    ];
    public static function codes(): array { return array_keys(self::ALL); }
    public static function nom(string $code): string { return self::ALL[$code]['nom'] ?? $code; }
    public static function isValid(string $code): bool { return isset(self::ALL[$code]); }
}
