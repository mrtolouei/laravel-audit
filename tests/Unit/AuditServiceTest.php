<?php

namespace MrTolouei\LaravelAudit\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use Mockery;
use MrTolouei\LaravelAudit\AuditService;
use MrTolouei\LaravelAudit\Support\AuditContext;
use MrTolouei\LaravelAudit\Support\CauserResolver;
use MrTolouei\LaravelAudit\Support\ChangeDetector;
use MrTolouei\LaravelAudit\Tests\TestCase;

class AuditServiceTest extends TestCase
{
    public function test_record_creates_audit_with_detected_changes_causer_and_context(): void
    {
        $model = Mockery::mock(Model::class);
        $causer = Mockery::mock(Model::class);

        $model->shouldReceive('audits')
            ->once()
            ->andReturn(
                $relation = Mockery::mock()
            );

        $relation->shouldReceive('create')
            ->once()
            ->with([
                'event' => 'updated',

                'original_values' => [
                    'name' => 'Ali',
                ],

                'changed_values' => [
                    'name' => 'Alireza',
                ],

                'causer_type' => 'users',
                'causer_id' => 1,

                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test Agent',
                'request_id' => 'request-123',
            ]);

        $changeDetector = Mockery::mock(ChangeDetector::class);

        $changeDetector
            ->shouldReceive('detect')
            ->once()
            ->with($model, 'updated')
            ->andReturn([
                'original' => [
                    'name' => 'Ali',
                ],
                'changed' => [
                    'name' => 'Alireza',
                ],
            ]);

        $causerResolver = Mockery::mock(CauserResolver::class);

        $causerResolver
            ->shouldReceive('resolve')
            ->once()
            ->andReturn($causer);

        $causer
            ->shouldReceive('getMorphClass')
            ->once()
            ->andReturn('users');

        $causer
            ->shouldReceive('getKey')
            ->once()
            ->andReturn(1);

        $context = Mockery::mock(AuditContext::class);

        $context
            ->shouldReceive('populateFromRequest')
            ->once()
            ->andReturnSelf();

        $context
            ->shouldReceive('ipAddress')
            ->once()
            ->andReturn('127.0.0.1');

        $context
            ->shouldReceive('userAgent')
            ->once()
            ->andReturn('Test Agent');

        $context
            ->shouldReceive('requestId')
            ->once()
            ->andReturn('request-123');

        $service = new AuditService(
            $changeDetector,
            $causerResolver,
            $context,
        );

        $service->record($model, 'updated');
    }
}