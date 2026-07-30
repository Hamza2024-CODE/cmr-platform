<?php

namespace App\Jobs;

use App\Models\RegistrationCampaign;
use App\Services\DistributionEngine;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RunDistributionJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public int $timeout = 600; // 10 minutes max for batch job execution

    public function __construct(
        public RegistrationCampaign $campaign
    ) {}

    public function handle(DistributionEngine $engine): void
    {
        $engine->executeRun($this->campaign);
    }
}
