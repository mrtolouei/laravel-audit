<?php

namespace MrTolouei\LaravelAudit\Tests\Unit\Support;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use MrTolouei\LaravelAudit\Concerns\Auditable;
use MrTolouei\LaravelAudit\Support\ChangeDetector;
use MrTolouei\LaravelAudit\Tests\TestCase;

class ChangeDetectorTest extends TestCase
{
    use RefreshDatabase;

    public function test_created_event_detects_all_attributes(): void
    {
        $model = new TestAuditableModel([
            'name' => 'Ali',
            'email' => 'ali@example.com',
        ]);

        $detector = app(ChangeDetector::class);

        $result = $detector->detect($model, 'created');

        $this->assertSame([], $result['original']);

        $this->assertSame([
            'name' => 'Ali',
            'email' => 'ali@example.com',
        ], $result['changed']);
    }

    public function test_created_event_respects_include(): void
    {
        $model = new TestAuditableModel([
            'name' => 'Ali',
            'email' => 'ali@example.com',
            'password' => 'secret',
        ]);

        $model->auditInclude = [
            'name',
            'email',
        ];

        $result = app(ChangeDetector::class)
            ->detect($model, 'created');

        $this->assertSame([
            'name' => 'Ali',
            'email' => 'ali@example.com',
        ], $result['changed']);
    }

    public function test_created_event_respects_exclude(): void
    {
        $model = new TestAuditableModel([
            'name' => 'Ali',
            'email' => 'ali@example.com',
            'password' => 'secret',
        ]);

        $model->auditExclude = [
            'password',
        ];

        $result = app(ChangeDetector::class)
            ->detect($model, 'created');

        $this->assertSame([
            'name' => 'Ali',
            'email' => 'ali@example.com',
        ], $result['changed']);
    }

    public function test_updated_event_returns_original_and_changed_values(): void
    {
        $model = new TestAuditableModel([
            'name' => 'Ali',
            'email' => 'old@example.com',
        ]);

        $model->syncOriginal();

        $model->name = 'Alireza';
        $model->email = 'new@example.com';

        $model->syncChanges();

        $result = app(ChangeDetector::class)
            ->detect($model, 'updated');

        $this->assertSame([
            'name' => 'Ali',
            'email' => 'old@example.com',
        ], $result['original']);

        $this->assertSame([
            'name' => 'Alireza',
            'email' => 'new@example.com',
        ], $result['changed']);
    }

    public function test_updated_event_respects_exclude(): void
    {
        $model = new TestAuditableModel([
            'name' => 'Ali',
            'email' => 'old@example.com',
        ]);

        $model->syncOriginal();

        $model->name = 'Alireza';
        $model->email = 'new@example.com';

        $model->auditExclude = ['email'];

        $model->syncChanges();

        $result = app(ChangeDetector::class)
            ->detect($model, 'updated');

        $this->assertSame([
            'name' => 'Ali',
        ], $result['original']);

        $this->assertSame([
            'name' => 'Alireza',
        ], $result['changed']);
    }

    public function test_deleted_event_returns_original_values(): void
    {
        $model = new TestAuditableModel([
            'name' => 'Ali',
            'email' => 'ali@example.com',
        ]);

        $result = app(ChangeDetector::class)
            ->detect($model, 'deleted');

        $this->assertSame([
            'name' => 'Ali',
            'email' => 'ali@example.com',
        ], $result['original']);

        $this->assertSame([], $result['changed']);
    }

    public function test_unsupported_event_throws_exception(): void
    {
        $model = new TestAuditableModel();

        $this->expectException(\InvalidArgumentException::class);

        app(ChangeDetector::class)
            ->detect($model, 'unknown');
    }
}

class TestAuditableModel extends \Illuminate\Database\Eloquent\Model
{
    use Auditable;

    protected $table = 'test_models';

    protected $guarded = [];

    public array $auditInclude = [];

    public array $auditExclude = [];

    public function getAuditInclude(): array
    {
        return $this->auditInclude;
    }

    public function getAuditExclude(): array
    {
        return $this->auditExclude;
    }
}