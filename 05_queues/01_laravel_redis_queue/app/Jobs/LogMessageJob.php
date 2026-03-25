<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogMessageJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $message)
    {
    }

    public function handle(): void
    {
        $logFile = storage_path('logs/queue_job.log');

        $line = sprintf(
            "[%s] %s\n",
            now()->format('Y-m-d H:i:s'),
            $this->message
        );

        file_put_contents($logFile, $line, FILE_APPEND);
    }
}
