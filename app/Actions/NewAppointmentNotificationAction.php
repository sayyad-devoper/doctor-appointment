<?php

namespace App\Actions;

use App\Mail\NewAppointmentMail;
use App\Models\Appointment;
use App\Traits\NotificationTrait;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewAppointmentNotificationAction
{
    use NotificationTrait;

    private $appointment;
    private $email;

    public function handle(Appointment $appointment, $email, $user = null)
    {
        try {
            $this->appointment = $appointment;
            $this->email = $email;
            $this->user = $user ?? $this->getUserByEmail($email);

            // $this->sendEmail();

            if ($this->user) {
                $title = "New Appointment Notification";

                $body = sprintf(
                    "From %s\nService: %s\nDate: %s\nTime: %s",
                    $this->appointment->user->name,
                    $this->appointment->service->name,
                    $this->appointment->date,
                    $this->appointment->time
                );

                $this->sendNotification($title, $body);
            }
        } catch (\Exception $exception) {
            Log::error("Error in handling advance request notification: ".$exception->getMessage());
        }
    }

    private function sendEmail(): void
    {
        try {
            Mail::to($this->email)->send(new NewAppointmentMail($this->appointment));
        } catch (\Exception $emailException) {
            Log::error("Error sending email to {$this->email}: ".$emailException->getMessage());
        }
    }
}
