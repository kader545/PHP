<?php
declare(strict_types=1);

namespace Foncier\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

class ApiClientTest extends TestCase
{
    private ApiClient $client;

    protected function setUp(): void
    {
        $this->client = new ApiClient(
            baseUrl: $_ENV['API_BASE_URL'] ?? 'https://foncier.gov.ne',
            timeout: 30,
        );
    }

    public function testClientIsInstantiable(): void
    {
        $this->assertInstanceOf(ApiClient::class, $this->client);
    }

    public function testSetTokenReturnsSelf(): void
    {
        $result = $this->client->setToken('test_token_jwt_hs256');
        $this->assertSame($this->client, $result);
    }

    public function testClearTokenReturnsSelf(): void
    {
        $this->client->setToken('test_token');
        $result = $this->client->clearToken();
        $this->assertSame($this->client, $result);
    }
}
