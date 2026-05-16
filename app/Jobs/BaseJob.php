<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Base job for production: configurable retries, timeout, and centralised logging.
 * Extend this for all queued jobs.
 */
abstract class BaseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Number of times to attempt the job. */
    public int $tries = 3;

    /** Max seconds the job can run. */
    public int $timeout = 120;

    /** Seconds to wait before retrying. */
    public int $backoff = 60;

    /** Delete the job if its models are missing. */
    public bool $deleteWhenMissingModels = true;

    /**
     * Handle job logic. Override in subclasses.
     */
    abstract public function handle(): void;

    /**
     * Log and report failure. Override to add custom handling.
     */
    public function failed(?Throwable $exception): void
    {
        Log::channel('daily')->error('Job failed: '.static::class, [
            'job' => static::class,
            'exception' => $exception?->getMessage(),
            'trace' => $exception?->getTraceAsString(),
            'attempts' => $this->attempts(),
        ]);
    }
}
