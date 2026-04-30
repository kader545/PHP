<?php
declare(strict_types=1);

namespace Foncier\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Foncier\Config\Roles;

class RolesTest extends TestCase
{
    public function testAdminIsNational(): void
    {
        $this->assertTrue(Roles::isNational(Roles::ADMIN));
    }

    public function testNotaireIsNotNational(): void
    {
        $this->assertFalse(Roles::isNational(Roles::NOTAIRE));
    }

    public function test29RolesDefined(): void
    {
        // 29 rôles RBAC FONCIER+ définis
        $constants = (new \ReflectionClass(Roles::class))->getConstants();
        $roles = array_filter($constants, fn ($v) => is_string($v) && !str_contains($v, '_ROLES'));
        $this->assertCount(29, $roles);
    }

    public function testEntityRolesContainNotaire(): void
    {
        $this->assertContains(Roles::NOTAIRE, Roles::ENTITY_ROLES);
    }
}
