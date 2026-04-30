<?php
declare(strict_types=1);

namespace Foncier\Config;

final class Roles
{
    public const ADMIN                 = 'ADMIN';
    public const AUDITEUR              = 'AUDITEUR';
    public const MINISTRE_URBANISME    = 'MINISTRE_URBANISME';
    public const RESPONSABLE_ANNF      = 'RESPONSABLE_ANNF';
    public const RESPONSABLE_BGU       = 'RESPONSABLE_BGU';
    public const DIRECTEUR_URBANISME   = 'DIRECTEUR_URBANISME';
    public const DIRECTEUR_CADASTRE    = 'DIRECTEUR_CADASTRE';
    public const DIRECTEUR_DOMAINE     = 'DIRECTEUR_DOMAINE';
    public const CHEF_CCFM             = 'CHEF_CCFM';
    public const EDITEUR_JO            = 'EDITEUR_JO';
    public const CHEF_URBANISME        = 'CHEF_URBANISME';
    public const CHEF_SERVICE_CADASTRE = 'CHEF_SERVICE_CADASTRE';
    public const ADMIN_COMMUNE         = 'ADMIN_COMMUNE';
    public const SECRETARIAT_CADASTRE  = 'SECRETARIAT_CADASTRE';
    public const AGENT_URBANISME       = 'AGENT_URBANISME';
    public const GEOMETRE              = 'GEOMETRE';
    public const TOPOGRAPHE            = 'TOPOGRAPHE';
    public const GUICHETIER_CCFM       = 'GUICHETIER_CCFM';
    public const AGENT_CCFM            = 'AGENT_CCFM';
    public const SECRETAIRE_CCFM       = 'SECRETAIRE_CCFM';
    public const MAIRE                 = 'MAIRE';
    public const AGENT_COMMUNE         = 'AGENT_COMMUNE';
    public const AGENT_DOMAINE         = 'AGENT_DOMAINE';
    public const ARCHIVISTE_ANNF       = 'ARCHIVISTE_ANNF';
    public const NOTAIRE               = 'NOTAIRE';
    public const BANQ_DIRECTEUR        = 'BANQ_DIRECTEUR';
    public const BANQ_AGENT            = 'BANQ_AGENT';
    public const JUGE_FONCIER          = 'JUGE_FONCIER';
    public const GREFFIER              = 'GREFFIER';
    public const HUISSIER              = 'HUISSIER';

    public const NATIONAL_ROLES = [self::ADMIN, self::AUDITEUR, self::MINISTRE_URBANISME, self::RESPONSABLE_ANNF, self::RESPONSABLE_BGU];
    public const REGION_ROLES   = [self::DIRECTEUR_URBANISME, self::CHEF_URBANISME, self::AGENT_URBANISME, self::DIRECTEUR_CADASTRE, self::CHEF_SERVICE_CADASTRE, self::GEOMETRE, self::TOPOGRAPHE, self::SECRETARIAT_CADASTRE, self::CHEF_CCFM, self::GUICHETIER_CCFM, self::AGENT_CCFM, self::SECRETAIRE_CCFM, self::MAIRE, self::ADMIN_COMMUNE, self::AGENT_COMMUNE, self::DIRECTEUR_DOMAINE, self::AGENT_DOMAINE, self::ARCHIVISTE_ANNF, self::EDITEUR_JO];
    public const ENTITY_ROLES   = [self::NOTAIRE, self::BANQ_DIRECTEUR, self::BANQ_AGENT, self::JUGE_FONCIER, self::GREFFIER, self::HUISSIER];

    public static function isNational(string $role): bool { return in_array($role, self::NATIONAL_ROLES, true); }
}
