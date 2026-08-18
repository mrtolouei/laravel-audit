<?php

namespace MrTolouei\LaravelAudit\Tests\Unit\Support;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
use MrTolouei\LaravelAudit\Support\CauserResolver;
use MrTolouei\LaravelAudit\Tests\TestCase;

class CauserResolverTest extends TestCase
{
    public function test_resolves_authenticated_user_from_default_guard(): void
    {
        $user = new TestUser([
            'id' => 1,
            'name' => 'Ali',
        ]);

        Auth::shouldReceive('user')
            ->once()
            ->andReturn($user);

        $resolver = new CauserResolver(Auth::getFacadeRoot());

        $this->assertSame(
            $user,
            $resolver->resolve()
        );
    }

    public function test_returns_null_when_no_authenticated_user_exists(): void
    {
        Auth::shouldReceive('user')
            ->once()
            ->andReturn(null);

        $resolver = new CauserResolver(Auth::getFacadeRoot());

        $this->assertNull(
            $resolver->resolve()
        );
    }

    public function test_causer_can_be_manually_set(): void
    {
        $user = new TestUser([
            'id' => 1,
        ]);

        $resolver = new CauserResolver(Auth::getFacadeRoot());

        $resolver->setCauser($user);

        $this->assertSame(
            $user,
            $resolver->resolve()
        );
    }

    public function test_causer_can_be_cleared(): void
    {
        $user = new TestUser([
            'id' => 1,
        ]);

        $resolver = new CauserResolver($this->app['auth']);

        $resolver->setCauser($user);

        $this->assertSame(
            $user,
            $resolver->resolve()
        );

        $resolver->clear();

        $this->assertNull(
            $resolver->resolve()
        );
    }
}

class TestUser extends Authenticatable
{
    protected $guarded = [];
}