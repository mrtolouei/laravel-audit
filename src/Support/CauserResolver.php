<?php

namespace MrTolouei\LaravelAudit\Support;

use Illuminate\Auth\AuthManager;
use Illuminate\Database\Eloquent\Model;

class CauserResolver
{
    protected ?Model $causer = null;

    public function __construct(
        protected AuthManager $auth,
    ) {
    }

    public function resolve(): ?Model
    {
        return $this->causer ?? $this->resolveFromAuth();
    }

    public function setCauser(?Model $causer): static
    {
        $this->causer = $causer;

        return $this;
    }

    public function clear(): static
    {
        $this->causer = null;

        return $this;
    }

    protected function resolveFromAuth(): ?Model
    {
        $guard = config('audit.causer.guard');

        $user = $guard
            ? $this->auth->guard($guard)->user()
            : $this->auth->user();

        return $user instanceof Model ? $user : null;
    }
}