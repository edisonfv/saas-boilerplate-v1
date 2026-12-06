<?php

namespace App\Console\Commands;

use App\Services\TenantAddons;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('subscriptions:end-addons')]
#[Description('Withdraw cancelled add-ons whose paid period is over.')]
class EndCancelledAddons extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(TenantAddons $addons): int
    {
        $ended = $addons->deactivateEnded();

        $this->info($ended === 0 ? 'No add-ons to end.' : "Ended {$ended} add-on(s).");

        return self::SUCCESS;
    }
}
