<?php

namespace MrTolouei\LaravelAudit\Tests\Unit\Support;

use Illuminate\Http\Request;
use MrTolouei\LaravelAudit\Support\AuditContext;
use MrTolouei\LaravelAudit\Tests\TestCase;

class AuditContextTest extends TestCase
{
    public function test_context_is_empty_by_default(): void
    {
        $context = new AuditContext();

        $this->assertNull($context->ipAddress());
        $this->assertNull($context->userAgent());
        $this->assertNull($context->requestId());
    }

    public function test_context_can_be_set_manually(): void
    {
        $context = new AuditContext();

        $context
            ->setIpAddress('127.0.0.1')
            ->setUserAgent('Test Agent')
            ->setRequestId('request-123');

        $this->assertSame('127.0.0.1', $context->ipAddress());
        $this->assertSame('Test Agent', $context->userAgent());
        $this->assertSame('request-123', $context->requestId());
    }

    public function test_context_can_be_populated_from_request(): void
    {
        $request = Request::create('/test');

        $request->headers->set('User-Agent', 'Test Browser');
        $request->headers->set('X-Request-ID', 'request-123');
        $request->server->set('REMOTE_ADDR', '192.168.1.10');

        $this->app->instance('request', $request);

        $context = new AuditContext();

        $context->populateFromRequest();

        $this->assertSame('192.168.1.10', $context->ipAddress());
        $this->assertSame('Test Browser', $context->userAgent());
        $this->assertSame('request-123', $context->requestId());
    }

    public function test_manual_values_are_not_overwritten_by_request(): void
    {
        $request = Request::create('/test');

        $request->headers->set('User-Agent', 'Request Agent');
        $request->headers->set('X-Request-ID', 'request-id');
        $request->server->set('REMOTE_ADDR', '192.168.1.10');

        $this->app->instance('request', $request);

        $context = new AuditContext();

        $context
            ->setIpAddress('127.0.0.1')
            ->setUserAgent('Manual Agent')
            ->setRequestId('manual-id');

        $context->populateFromRequest();

        $this->assertSame('127.0.0.1', $context->ipAddress());
        $this->assertSame('Manual Agent', $context->userAgent());
        $this->assertSame('manual-id', $context->requestId());
    }

    public function test_populate_from_request_does_not_fail_without_request(): void
    {
        $this->app->forgetInstance('request');

        $context = new AuditContext();

        $context->populateFromRequest();

        $this->assertNull($context->ipAddress());
        $this->assertNull($context->userAgent());
        $this->assertNull($context->requestId());
    }
}