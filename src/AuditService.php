<?php

namespace MrTolouei\LaravelAudit;

use Illuminate\Database\Eloquent\Model;
use MrTolouei\LaravelAudit\Support\AuditContext;
use MrTolouei\LaravelAudit\Support\CauserResolver;
use MrTolouei\LaravelAudit\Support\ChangeDetector;

class AuditService
{
    public function __construct(
        protected ChangeDetector $changeDetector,
        protected CauserResolver $causerResolver,
        protected AuditContext   $context,
    )
    {
    }

    public function record(Model $model, string $event): void
    {
        $changes = $this->changeDetector->detect($model, $event);

        $causer = $this->causerResolver->resolve();

        $this->context->populateFromRequest();

        $model->audits()->create([
            'event' => $event,

            'original_values' => $changes['original'],
            'changed_values' => $changes['changed'],

            'causer_type' => $causer?->getMorphClass(),
            'causer_id' => $causer?->getKey(),

            'ip_address' => $this->context->ipAddress(),
            'user_agent' => $this->context->userAgent(),
            'request_id' => $this->context->requestId(),
        ]);
    }
}