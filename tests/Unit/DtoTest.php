<?php
declare(strict_types=1);

namespace Foncier\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Foncier\DTOs\Auth\LoginIn;

class DtoTest extends TestCase
{
    public function testLoginInFromArray(): void
    {
        $dto = LoginIn::fromArray([
            'email'    => 'notaire@foncier.gov.ne',
            'password' => 'Notaire@2026!',
        ]);
        $this->assertEquals('notaire@foncier.gov.ne', $dto->email);
    }

    public function testLoginInToArray(): void
    {
        $dto = LoginIn::fromArray([
            'email'    => 'notaire@foncier.gov.ne',
            'password' => 'Notaire@2026!',
        ]);
        $arr = $dto->toArray();
        $this->assertArrayHasKey('email', $arr);
        $this->assertArrayHasKey('password', $arr);
    }
}
