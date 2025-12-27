<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;

class NotificationService
{
    protected $messaging;

    public function __construct()
    {
        try {
            $factory = (new Factory)->withServiceAccount(config('firebase.credentials'));
            $this->messaging = $factory->createMessaging();
        } catch (\Exception $e) {
            Log::error('Failed to initialize Firebase Messaging: ' . $e->getMessage());
            $this->messaging = null;
        }
    }

    public function sendToUser(User $user, string $title, string $body, array $data = []): bool
    {
        if (!$user->canReceiveNotifications()) {
            Log::info("User {$user->id} has notifications disabled");
            return false;
        }

        $devices = $user->activeDevices;

        if ($devices->isEmpty()) {
            Log::info("User {$user->id} has no active devices");
            return false;
        }

        $success = false;

        foreach ($devices as $device) {
            try {
                $result = $this->sendToDevice($device->fcm_token, $title, $body, $data);
                if ($result) {
                    $success = true;
                    $device->markAsUsed();
                }
            } catch (\Exception $e) {
                Log::error("Failed to send notification to device {$device->id}: " . $e->getMessage());

                if ($this->isInvalidToken($e)) {
                    $device->deactivate();
                    Log::info("Deactivated device {$device->id} due to invalid token");
                }
            }
        }

        return $success;
    }

    public function sendToDevice(string $fcmToken, string $title, string $body, array $data = []): bool
    {
        if (!$this->messaging) {
            Log::error('Firebase Messaging not initialized');
            return false;
        }

        try {
            $notification = FirebaseNotification::create($title, $body);

            $message = CloudMessage::withTarget('token', $fcmToken)
                ->withNotification($notification)
                ->withData($data);

            $this->messaging->send($message);

            Log::info("Notification sent successfully to token: " . substr($fcmToken, 0, 20) . "...");

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send FCM notification: ' . $e->getMessage());
            throw $e;
        }
    }

    public function sendToMultipleDevices(array $fcmTokens, string $title, string $body, array $data = []): array
    {
        if (!$this->messaging) {
            Log::error('Firebase Messaging not initialized');
            return ['success' => 0, 'failure' => count($fcmTokens)];
        }

        $results = ['success' => 0, 'failure' => 0];

        foreach ($fcmTokens as $token) {
            try {
                if ($this->sendToDevice($token, $title, $body, $data)) {
                    $results['success']++;
                } else {
                    $results['failure']++;
                }
            } catch (\Exception $e) {
                $results['failure']++;
            }
        }

        return $results;
    }

    public function sendOrderNotification(User $user, string $orderNumber, string $status): bool
    {
        if (!$user->canReceiveOrderNotifications()) {
            return false;
        }

        $messages = [
            'CONFIRMED' => [
                'title' => 'Commande confirmée',
                'body' => "Votre commande {$orderNumber} a été confirmée avec succès.",
            ],
            'PROCESSING' => [
                'title' => 'Commande en cours',
                'body' => "Votre commande {$orderNumber} est en cours de préparation.",
            ],
            'SHIPPED' => [
                'title' => 'Commande expédiée',
                'body' => "Votre commande {$orderNumber} a été expédiée. Vous la recevrez bientôt.",
            ],
            'DELIVERED' => [
                'title' => 'Commande livrée',
                'body' => "Votre commande {$orderNumber} a été livrée avec succès. Merci pour votre achat!",
            ],
            'CANCELLED' => [
                'title' => 'Commande annulée',
                'body' => "Votre commande {$orderNumber} a été annulée.",
            ],
        ];

        if (!isset($messages[$status])) {
            return false;
        }

        $message = $messages[$status];

        return $this->sendToUser(
            $user,
            $message['title'],
            $message['body'],
            [
                'type' => 'order',
                'order_number' => $orderNumber,
                'status' => $status,
            ]
        );
    }

    public function sendCampaignNotification(User $user, string $campaignTitle, string $type = 'started'): bool
    {
        if (!$user->canReceiveCampaignNotifications()) {
            return false;
        }

        $messages = [
            'started' => [
                'title' => 'Nouvelle vente flash!',
                'body' => "{$campaignTitle} vient de commencer. Ne manquez pas cette occasion!",
            ],
            'ending_soon' => [
                'title' => 'Dernière chance!',
                'body' => "{$campaignTitle} se termine dans 24 heures. Profitez-en maintenant!",
            ],
        ];

        if (!isset($messages[$type])) {
            return false;
        }

        $message = $messages[$type];

        return $this->sendToUser(
            $user,
            $message['title'],
            $message['body'],
            [
                'type' => 'campaign',
                'campaign_title' => $campaignTitle,
                'notification_type' => $type,
            ]
        );
    }

    public function broadcastToAllUsers(string $title, string $body, array $data = []): array
    {
        $users = User::where('is_active', true)
            ->where('notifications_enabled', true)
            ->get();

        $results = ['success' => 0, 'failure' => 0];

        foreach ($users as $user) {
            try {
                if ($this->sendToUser($user, $title, $body, $data)) {
                    $results['success']++;
                } else {
                    $results['failure']++;
                }
            } catch (\Exception $e) {
                $results['failure']++;
            }
        }

        return $results;
    }

    protected function isInvalidToken(\Exception $e): bool
    {
        $message = $e->getMessage();

        return str_contains($message, 'registration-token-not-registered') ||
               str_contains($message, 'invalid-registration-token') ||
               str_contains($message, 'Requested entity was not found');
    }
}
