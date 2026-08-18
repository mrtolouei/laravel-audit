<?php

namespace MrTolouei\LaravelAudit\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use MrTolouei\LaravelAudit\AuditService;
use MrTolouei\LaravelAudit\Models\Audit;

trait Auditable
{
    public static function bootAuditable(): void
    {
        foreach (static::getAuditEvents() as $event) {
            static::registerModelEvent($event, function (Model $model) use ($event) {
                app(AuditService::class)->record($model, $event);
            });
        }
    }

    public static function getAuditEvents(): array
    {
        return config('audit.events', [
            'created',
            'updated',
            'deleted',
            'restored',
        ]);
    }

    public function getAuditInclude(): array
    {
        return [];
    }

    public function getAuditExclude(): array
    {
        return [];
    }

    public function audits(): MorphMany
    {
        return $this->morphMany(Audit::class, 'subject');
    }
}