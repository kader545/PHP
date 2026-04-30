<?php
declare(strict_types=1);

namespace Foncier\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Foncier\Core\ScopeFilter;
use Foncier\Config\Roles;

class ScopeFilterTest extends TestCase
{
    public function testAdminVoitNational(): void
    {
        $sf = ScopeFilter::fromUser(['role' => Roles::ADMIN, 'region' => 'NIA']);
        $this->assertTrue($sf->peutVoirNational());
        $this->assertEmpty($sf->filtresActifs());
    }

    public function testAgentFiltreSaRegion(): void
    {
        $sf = ScopeFilter::fromUser(['role' => Roles::GUICHETIER_CCFM, 'region' => 'NIA']);
        $filtres = $sf->filtresActifs();
        $this->assertArrayHasKey('region', $filtres);
        $this->assertEquals('NIA', $filtres['region']);
    }

    public function testNotaireFiltreSonEtude(): void
    {
        $sf = ScopeFilter::fromUser([
            'role'      => Roles::NOTAIRE,
            'region'    => null,
            'entite_id' => 'notaire-uuid-001',
        ]);
        $filtres = $sf->filtresActifs();
        $this->assertArrayHasKey('entite_id', $filtres);
        $this->assertEquals('notaire-uuid-001', $filtres['entite_id']);
    }

    public function testPeutVoirRegion(): void
    {
        $sf = ScopeFilter::fromUser(['role' => Roles::AGENT_COMMUNE, 'region' => 'NIA']);
        $this->assertTrue($sf->peutVoirRegion('NIA'));
        $this->assertFalse($sf->peutVoirRegion('ZDR'));
    }

    public function testApplyMergeParams(): void
    {
        $sf = ScopeFilter::fromUser(['role' => Roles::GEOMETRE, 'region' => 'MAR']);
        $result = $sf->apply(['page' => 1, 'limit' => 20]);
        $this->assertEquals(1, $result['page']);
        $this->assertEquals('MAR', $result['region']);
    }

    public function testAuditeurPasDeFiltre(): void
    {
        $sf = ScopeFilter::fromUser(['role' => Roles::AUDITEUR]);
        $this->assertEmpty($sf->filtresActifs());
        $this->assertTrue($sf->peutVoirNational());
    }
}
