<?php

use Illuminate\Foundation\Bus\Dispatchable;

use function PHPStan\Testing\assertType;

class DispatchableJob
{
    use Dispatchable;

    public function __construct(public string $name = '')
    {
    }

    public function withoutSaving(): static
    {
        return $this;
    }
}

assertType('Illuminate\Foundation\Bus\PendingDispatch<DispatchableJob>', DispatchableJob::dispatch());
assertType('Illuminate\Foundation\Bus\PendingDispatch<DispatchableJob>', DispatchableJob::dispatch('foo')->onQueue('high'));
assertType('Illuminate\Foundation\Bus\PendingDispatch<DispatchableJob>|Illuminate\Support\Fluent', DispatchableJob::dispatchIf(true));
assertType('Illuminate\Foundation\Bus\PendingDispatch<DispatchableJob>|Illuminate\Support\Fluent', DispatchableJob::dispatchUnless(false));

// Methods are proxied to the underlying job...
DispatchableJob::dispatch()->withoutSaving();
