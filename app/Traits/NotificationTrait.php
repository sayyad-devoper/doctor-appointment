<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Log;

trait NotificationTrait
{
    protected $user;

    /**
     * Get a user by their work email.
     *
     * @param  string  $email
     * @return User|null
     */
    protected function getUserByEmail(string $email): ?User
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            Log::warning("User with email: {$email} not found.");
        }

        return $user;
    }

    /**
     * Sends a notification to the user's latest device with a valid FCM token.
     *
     * @param  string  $title
     * @param  string  $body
     * @return void
     */
    protected function sendNotification(string $title, string $body): void
    {
        try {

            $fcmToken = $this->user->fcm_token;

            // If FCM token is missing, do nothing
            if (!$fcmToken) {
                Log::warning("FCM token is missing for user ID: {$this->user->id}.");
                return;
            }

            // Send the notification via FirebaseService
            (new \App\Services\FirebaseService())->sendNotification($fcmToken, $title, $body);

            Log::info("Notification sent successfully to user ID: {$this->user->id}.");
        } catch (\Exception $notificationException) {
            Log::error("Error sending notification to user ID: {$this->user->id}: ".$notificationException->getMessage());
        }
    }

}
