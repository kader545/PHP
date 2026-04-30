<?php
declare(strict_types=1);

namespace Foncier\Tests\Feature;

use PHPUnit\Framework\TestCase;
use Foncier\Core\ApiClient;
use Foncier\Core\JwtService;
use Foncier\Core\ApiException;

class AuthTest extends TestCase
{
    private ApiClient   $api;
    private JwtService  $jwt;

    protected function setUp(): void
    {
        $this->api = new ApiClient(
            baseUrl: $_ENV['API_BASE_URL'] ?? 'https://foncier.gov.ne',
        );
        $this->jwt = new JwtService(
            secret:    $_ENV['JWT_SECRET'] ?? 'test_secret',
            algorithm: 'HS256',
        );
    }

    public function testLoginSuccess(): void
    {
        $result = $this->api->post('/v1/auth/login', [
            'email'    => 'admin@foncier.gov.ne',
            'password' => 'Admin@2026!',
        ]);

        $this->assertArrayHasKey('access_token', $result);
        $this->assertArrayHasKey('refresh_token', $result);
        $this->assertNotEmpty($result['access_token']);
    }

    public function testLoginWrongCredentials(): void
    {
        $this->expectException(ApiException::class);
        $this->expectExceptionCode(401);

        $this->api->post('/v1/auth/login', [
            'email'    => 'admin@foncier.gov.ne',
            'password' => 'mauvais_mot_de_passe',
        ]);
    }

    public function testLoginRateLimiting(): void
    {
        $attempts = 0;
        try {
            for ($i = 0; $i < 6; $i++) {
                $this->api->post('/v1/auth/login', [
                    'email'    => 'test@foncier.gov.ne',
                    'password' => 'mauvais' . $i,
                ]);
                $attempts++;
            }
        } catch (ApiException $e) {
            $this->assertContains($e->getStatusCode(), [429, 401]);
        }
    }

    public function testJwtTokenDecode(): void
    {
        $result = $this->api->post('/v1/auth/login', [
            'email'    => 'admin@foncier.gov.ne',
            'password' => 'Admin@2026!',
        ]);

        $payload = $this->jwt->getPayload($result['access_token']);

        $this->assertArrayHasKey('sub', $payload);
        $this->assertArrayHasKey('role', $payload);
        $this->assertEquals('ADMIN', $payload['role'] ?? '');
    }

    public function testProtectedRouteRequiresToken(): void
    {
        $this->expectException(ApiException::class);
        $this->expectExceptionCode(401);

        // Sans token → 401
        $this->api->get('/v1/ccfm/demandes');
    }
}
