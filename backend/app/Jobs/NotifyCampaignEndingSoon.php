<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NotifyCampaignEndingSoon implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $campaign;

    public function __construct(Campaign $campaign)
    {
        $this->campaign = $campaign;
    }

    public function handle(NotificationService $notificationService): void
    {
        $users = User::where('is_active', true)
            ->where('notifications_enabled', true)
            ->where('campaign_notifications', true)
            ->get();

        $successCount = 0;
        $failureCount = 0;

        foreach ($users as $user) {
            try {
                if ($notificationService->sendCampaignNotification($user, $this->campaign->title, 'ending_soon')) {
                    $successCount++;
                } else {
                    $failureCount++;
                }
            } catch (\Exception $e) {
                $failureCount++;
                Log::error("Failed to send campaign ending notification to user {$user->id}: " . $e->getMessage());
            }
        }

        Log::info("Campaign ending notification sent: {$successCount} success, {$failureCount} failures");
    }
}
