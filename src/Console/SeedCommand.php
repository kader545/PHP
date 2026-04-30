<?php
declare(strict_types=1);

namespace Foncier\Console;

use Foncier\Core\ApiClient;

/**
 * Commande de seeding — Crée les 29 comptes utilisateurs via l'API
 * Usage : php artisan seed
 */
class SeedCommand
{
    private const SEED_USERS = [
        ['email'=>'admin@foncier.gov.ne',        'password'=>'Admin@2026!',    'role'=>'ADMIN',               'region'=>null],
        ['email'=>'auditeur@foncier.gov.ne',      'password'=>'Audit@2026!',    'role'=>'AUDITEUR',            'region'=>null],
        ['email'=>'ministre@foncier.gov.ne',      'password'=>'Ministre@2026!', 'role'=>'MINISTRE_URBANISME',  'region'=>null],
        ['email'=>'resp.annf@foncier.gov.ne',     'password'=>'ANNF@2026!',     'role'=>'RESPONSABLE_ANNF',    'region'=>null],
        ['email'=>'bgu@foncier.gov.ne',           'password'=>'BGU@2026!',      'role'=>'RESPONSABLE_BGU',     'region'=>null],
        ['email'=>'dir.urb@foncier.gov.ne',       'password'=>'DirUrb@2026!',   'role'=>'DIRECTEUR_URBANISME', 'region'=>'NIA'],
        ['email'=>'dir.cadastre@foncier.gov.ne',  'password'=>'DirCad@2026!',   'role'=>'DIRECTEUR_CADASTRE',  'region'=>'NIA'],
        ['email'=>'dir.domaine@foncier.gov.ne',   'password'=>'Dom@2026!',      'role'=>'DIRECTEUR_DOMAINE',   'region'=>'NIA'],
        ['email'=>'chef.ccfm@foncier.gov.ne',     'password'=>'CCFM@2026!',     'role'=>'CHEF_CCFM',           'region'=>'NIA'],
        ['email'=>'editeur.jo@foncier.gov.ne',    'password'=>'JO@2026!',       'role'=>'EDITEUR_JO',          'region'=>null],
        ['email'=>'agent.urb@foncier.gov.ne',     'password'=>'AgtUrb@2026!',   'role'=>'AGENT_URBANISME',     'region'=>'NIA'],
        ['email'=>'geometre@foncier.gov.ne',      'password'=>'Geo@2026!',      'role'=>'GEOMETRE',            'region'=>'NIA'],
        ['email'=>'topographe@foncier.gov.ne',    'password'=>'Topo@2026!',     'role'=>'TOPOGRAPHE',          'region'=>'NIA'],
        ['email'=>'agent.ccfm@foncier.gov.ne',    'password'=>'AgtCCFM@2026!',  'role'=>'GUICHETIER_CCFM',     'region'=>'NIA'],
        ['email'=>'maire@foncier.gov.ne',         'password'=>'Maire@2026!',    'role'=>'MAIRE',               'region'=>'NIA'],
        ['email'=>'agent.commune@foncier.gov.ne', 'password'=>'AgtComm@2026!',  'role'=>'AGENT_COMMUNE',       'region'=>'NIA'],
        ['email'=>'agent.domaine@foncier.gov.ne', 'password'=>'AgtDom@2026!',   'role'=>'AGENT_DOMAINE',       'region'=>'NIA'],
        ['email'=>'archiviste@foncier.gov.ne',    'password'=>'Archive@2026!',  'role'=>'ARCHIVISTE_ANNF',     'region'=>'NIA'],
        ['email'=>'notaire@foncier.gov.ne',       'password'=>'Notaire@2026!',  'role'=>'NOTAIRE',             'region'=>null],
        ['email'=>'dir.banque@foncier.gov.ne',    'password'=>'BanqDir@2026!',  'role'=>'BANQ_DIRECTEUR',      'region'=>null],
        ['email'=>'agent.banque@foncier.gov.ne',  'password'=>'BanqAgt@2026!',  'role'=>'BANQ_AGENT',          'region'=>null],
        ['email'=>'juge@justice.foncier.ne',      'password'=>'Juge@2026!',     'role'=>'JUGE_FONCIER',        'region'=>null],
        ['email'=>'greffier@justice.foncier.ne',  'password'=>'Greff@2026!',    'role'=>'GREFFIER',            'region'=>null],
        ['email'=>'huissier@justice.foncier.ne',  'password'=>'Huis@2026!',     'role'=>'HUISSIER',            'region'=>null],
        ['email'=>'chef.urb@foncier.gov.ne',      'password'=>'ChefUrb@2026!',  'role'=>'CHEF_URBANISME',      'region'=>'NIA'],
        ['email'=>'chef.cadastre@foncier.gov.ne', 'password'=>'ChefCad@2026!',  'role'=>'CHEF_SERVICE_CADASTRE','region'=>'NIA'],
        ['email'=>'admin.commune@foncier.gov.ne', 'password'=>'AComm@2026!',    'role'=>'ADMIN_COMMUNE',       'region'=>'NIA'],
        ['email'=>'secretariat@foncier.gov.ne',   'password'=>'Sec@2026!',      'role'=>'SECRETARIAT_CADASTRE','region'=>'NIA'],
        ['email'=>'secretaire.ccfm@foncier.gov.ne','password'=>'SecCCFM@2026!', 'role'=>'SECRETAIRE_CCFM',     'region'=>'NIA'],
    ];

    public function __construct(private ApiClient $api) {}

    public function run(): void
    {
        // Login admin
        $result = $this->api->post('/v1/auth/login', [
            'email' => 'admin@foncier.gov.ne', 'password' => 'Admin@2026!',
        ]);
        $this->api->setToken($result['access_token']);

        $created = 0;
        foreach (self::SEED_USERS as $user) {
            try {
                $this->api->post('/v1/admin/users', $user);
                $created++;
                echo "  ✓ {$user['email']} ({$user['role']})\n";
            } catch (\Exception $e) {
                echo "  ✗ {$user['email']} : " . $e->getMessage() . "\n";
            }
        }
        echo "\nSeeding terminé : $created/" . count(self::SEED_USERS) . " utilisateurs créés.\n";
    }
}
