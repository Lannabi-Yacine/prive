<?php

namespace App\Console\Commands;

use App\Jobs\NotifyCampaignEndingSoon;
use App\Jobs\NotifyCampaignStarted;
use App\Models\Campaign;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendCampaignNotifications extends Command
{
    protected $signature = 'notifications:campaigns';

    protected $description = 'Send notifications for campaigns starting or ending soon';

    public function handle(): int
    {
        $this->info('Checking for campaigns to notify...');

        $this->notifyCampaignsStarting();
        $this->notifyCampaignsEndingSoon();

        $this->info('Campaign notifications check complete.');

        return 0;
    }

    protected function notifyCampaignsStarting(): void
    {
        $campaignsStarting = Campaign::where('status', 'ACTIVE')
            ->whereBetween('start_date', [now()->subMinutes(5), now()->addMinutes(5)])
            ->get();

        foreach ($campaignsStarting as $campaign) {
            $this->info("Dispatching started notification for campaign: {$campaign->title}");
            NotifyCampaignStarted::dispatch($campaign);
            Log::info("Dispatched campaign started notification for: {$campaign->title}");
        }

        $this->info("Found {$campaignsStarting->count()} campaigns starting.");
    }

    protected function notifyCampaignsEndingSoon(): void
    {
        $endDate = now()->addDay();
        $startDate = now()->addDay()->subHours(2);

        $campaignsEnding = Campaign::where('status', 'ACTIVE')
            ->whereBetween('end_date', [$startDate, $endDate])
            ->get();

        foreach ($campaignsEnding as $campaign) {
            $this->info("Dispatching ending soon notification for campaign: {$campaign->title}");
            NotifyCampaignEndingSoon::dispatch($campaign);
            Log::info("Dispatched campaign ending notification for: {$campaign->title}");
        }

        $this->info("Found {$campaignsEnding->count()} campaigns ending soon.");
    }
}
