<?php

namespace MrTolouei\LaravelAudit\Support;

class AuditContext
{
    protected ?string $ipAddress = null;
    protected ?string $userAgent = null;
    protected ?string $requestId = null;

    public function ipAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function requestId(): ?string
    {
        return $this->requestId;
    }

    public function setIpAddress(string $ipAddress): self
    {
        $this->ipAddress = $ipAddress;
        return $this;
    }

    public function setUserAgent(string $userAgent): self
    {
        $this->userAgent = $userAgent;
        return $this;
    }

    public function setRequestId(string $requestId): self
    {
        $this->requestId = $requestId;
        return $this;
    }

    public function populateFromRequest(): self
    {
        if (!app()->bound('request')) {
            return $this;
        }

        $request = request();

        $this->ipAddress ??= $request->ip();
        $this->userAgent ??= $request->userAgent();
        $this->requestId ??= $request->header('X-Request-ID');

        return $this;
    }

    public function userAgent(): ?string
    {
        return $this->userAgent;
    }
}