<?php

namespace App\Actions;

use App\Mail\NewAppointmentMail;
use App\Models\Appointment;
use App\Traits\NotificationTrait;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReAppointmentNotificationAction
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

            //  $this->sendEmail();

            if ($this->user) {
                $title = "Follow-Up Appointment Notification";

                $body = sprintf(
                    "Dear %s,\n\nYou recently had an appointment:\n\nDoctor: %s\nService: %s\nDate: %s\nTime: %s\nStatus: %s\n\nWould you like to schedule a follow-up or re-check appointment for continued care? Please let us know at your earliest convenience.",
                    $this->appointment->user->name,
                    $this->appointment->doctor->name, // Assuming there's a 'doctor' relationship
                    $this->appointment->service->name,
                    $this->appointment->date,
                    $this->appointment->time,
                    $this->appointment->status->name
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
