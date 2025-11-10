<?php

namespace App\Console\Commands;

use App\Actions\ReAppointmentNotificationAction;
use App\Models\Appointment;
use Illuminate\Console\Command;

class SendReappointmentNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-reappointment-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications to patients for reappointments after two months';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Fetch appointments completed exactly two months ago
        $appointments = Appointment::query()
            ->where('status', 'completed') // Only completed appointments
            ->whereBetween('date', [
                now()->subMonths(3)->startOfMonth()->toDateString(), // Start of 3 months ago
                now()->subMonths(2)->startOfMonth()->subDay()->toDateString(), // End of 3 months ago
            ])
            ->get();

        // Iterate through each appointment and send notification
        foreach ($appointments as $appointment) {
            app(ReAppointmentNotificationAction::class)->handle(
                $appointment,
                $appointment->user->email,
                $appointment->user
            );
        }

        $this->info('Reappointment notifications have been sent.');
    }
}
