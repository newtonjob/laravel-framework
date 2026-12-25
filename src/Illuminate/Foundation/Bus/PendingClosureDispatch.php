<?php

namespace Illuminate\Foundation\Bus;

use Closure;

/**
 * @extends \Illuminate\Foundation\Bus\PendingDispatch<\Illuminate\Queue\CallQueuedClosure>
 */
class PendingClosureDispatch extends PendingDispatch
{
    /**
     * Add a callback to be executed if the job fails.
     *
     * @return $this
     */
    public function catch(Closure $callback)
    {
        $this->job->onFailure($callback);

        return $this;
    }
}
