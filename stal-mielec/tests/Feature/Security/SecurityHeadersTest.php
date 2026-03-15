<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    private array $requiredHeaders = [
        'X-Content-Type-Options'  => 'nosniff',
        'X-Frame-Options'         => 'SAMEORIGIN',
        'X-XSS-Protection'        => '1; mode=block',
        'Referrer-Policy'         => 'strict-origin-when-cross-origin',
        'Permissions-Policy'      => 'camera=(), microphone=(), geolocation=()',
        'X-Permitted-Cross-Domain-Policies' => 'none',
    ];

    public function test_home_page_has_all_security_headers(): void
    {
        $response = $this->get('/');

        foreach ($this->requiredHeaders as $header => $value) {
            $response->assertHeader($header, $value);
        }
    }

    public function test_admin_pages_have_security_headers(): void
    {
        $response = $this->get('/login');

        foreach ($this->requiredHeaders as $header => $value) {
            $response->assertHeader($header, $value);
        }
    }

    public function test_api_responses_have_security_headers(): void
    {
        $response = $this->getJson('/api/v1/clubs');

        foreach ($this->requiredHeaders as $header => $value) {
            $response->assertHeader($header, $value);
        }
    }

    public function test_content_security_policy_is_set(): void
    {
        $response = $this->get('/');

        $csp = $response->headers->get('Content-Security-Policy');

        $this->assertNotNull($csp, 'CSP header should be present');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("form-action 'self'", $csp);
        $this->assertStringContainsString("base-uri 'self'", $csp);
    }

    public function test_response_does_not_expose_server_info(): void
    {
        $response = $this->get('/');

        // Server header should not expose PHP version or server software details
        $server = $response->headers->get('Server', '');
        $xPowered = $response->headers->get('X-Powered-By', '');

        $this->assertStringNotContainsStringIgnoringCase('php', $xPowered);
        $this->assertStringNotContainsStringIgnoringCase('apache/2.', $server);
        $this->assertStringNotContainsStringIgnoringCase('nginx/1.', $server);
    }
}
