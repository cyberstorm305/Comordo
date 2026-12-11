<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_pages_send_the_security_headers(): void
    {
        foreach (['/', '/contact', '/robots.txt', '/no-such-page'] as $url) {
            $response = $this->get($url);

            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('Content-Security-Policy', "frame-ancestors 'self'");
        }
    }

    public function test_layout_sets_referrer_policy_for_the_static_export(): void
    {
        $this->get('/')->assertSee('<meta name="referrer" content="strict-origin-when-cross-origin">', false);
    }

    public function test_hsts_only_over_https(): void
    {
        $this->get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }
}
