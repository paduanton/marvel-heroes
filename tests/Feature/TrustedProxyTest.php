<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

final class TrustedProxyTest extends TestCase
{
    private string|false $previousProxies;

    protected function setUp(): void
    {
        $this->previousProxies = getenv('TRUSTED_PROXIES');
        putenv('TRUSTED_PROXIES=192.0.2.15, 198.51.100.0/24, *, **, 0.0.0.0/0, ::/0, 203.0.113.0/99');

        parent::setUp();

        Route::get('/api/test-request-origin', fn (Request $request) => [
            'secure' => $request->isSecure(),
            'ip' => $request->ip(),
        ]);
    }

    protected function tearDown(): void
    {
        try {
            parent::tearDown();
        } finally {
            putenv($this->previousProxies === false ? 'TRUSTED_PROXIES' : 'TRUSTED_PROXIES='.$this->previousProxies);
        }
    }

    public function test_uses_the_origin_and_client_ip_forwarded_by_a_configured_proxy(): void
    {
        foreach (['192.0.2.15', '198.51.100.9'] as $proxy) {
            $this->withServerVariables(['REMOTE_ADDR' => $proxy])
                ->getJson('/api/test-request-origin', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-For' => '203.0.113.17'])
                ->assertOk()
                ->assertExactJson(['secure' => true, 'ip' => '203.0.113.17']);
        }
    }

    public function test_ignores_forwarded_origin_and_ip_outside_the_configured_proxies(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.50'])
            ->getJson('/api/test-request-origin', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-For' => '203.0.113.17'])
            ->assertOk()
            ->assertExactJson(['secure' => false, 'ip' => '203.0.113.50']);
    }
}
