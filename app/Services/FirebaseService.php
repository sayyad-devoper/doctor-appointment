<?php

namespace App\Services;


use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;

class FirebaseService
{
    public $messaging;

    public function __construct()
    {
        $service_path = public_path('firebase.json');
        $factory = (new Factory)->withServiceAccount($service_path);
        $this->messaging = $factory->createMessaging();
    }

    public function sendNotification($token, $title, $body, $data = [])
    {
        try {
            $messaging = CloudMessage::withTarget('token', $token)
                ->withNotification(['title' => $title, 'body' => $body])
                ->withData($data);

            $this->messaging->send($messaging);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }
    }
}
