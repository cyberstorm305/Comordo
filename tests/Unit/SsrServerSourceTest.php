<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class SsrServerSourceTest extends TestCase
{
    public function test_ssr_server_listens_on_loopback_only(): void
    {
        // Inertia's createServer defaults to 0.0.0.0 and serves an unauthenticated /shutdown,
        // so the bundle must pin the host to loopback (Laravel and site:export call 127.0.0.1).
        $ssr = file_get_contents(__DIR__.'/../../resources/js/ssr.js');

        $this->assertMatchesRegularExpression("/host:\s*'127\.0\.0\.1'/", $ssr);
        $this->assertMatchesRegularExpression('/port:\s*Number\(process\.env\.INERTIA_SSR_PORT\)\s*\|\|\s*13714/', $ssr);
    }
}
