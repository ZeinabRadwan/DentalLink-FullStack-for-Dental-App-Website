<?php

namespace App\Jobs;

use Illuminate\Support\Facades\Log;

/**
 * Example job for testing the queue. Dispatch with: ExampleJob::dispatch();
 */
class ExampleJob extends BaseJob
{
    public function __construct(
        public string $message = 'Example job ran'
    ) {}

    public function handle(): void
    {
        Log::channel('daily')->info('ExampleJob', ['message' => $this->message]);
    }
}
