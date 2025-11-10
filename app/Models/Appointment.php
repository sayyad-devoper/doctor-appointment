<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'date',
        'time',
        'status',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'status' => AppointmentStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public static function getAvailableTimeSlots($date)
    {
        // Ensure date is provided
        if (!$date) {
            return response()->json(['error' => 'Date is required'], 400);
        }

        // Parse date to ensure it's valid
        try {
            $date = Carbon::parse($date)->startOfDay();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid date'], 400);
        }

        $appointments = Appointment::whereDate('date', $date)
            ->whereIn('status', ['scheduled', 'completed', 'new', 'rescheduled']) // Adjust statuses as needed
            ->pluck('time')
            ->toArray();

        $allTimeSlots = [];
        $startTime = Carbon::create($date->year, $date->month, $date->day, 9, 0, 0); // Start at 1:00 AM
        $endTime = Carbon::create($date->year, $date->month, $date->day, 17, 0, 0); // End at 12:00 AM

        while ($startTime < $endTime) {
            $slot24Hours = $startTime->format('H:i'); // 24-hour format for matching
            $slot12Hours = $startTime->format('g:i A'); // 12-hour format with AM/PM

            // Add slot if it's not in the booked appointments
            if (!in_array($slot24Hours, $appointments)) {
                $allTimeSlots[$slot24Hours] = $slot12Hours;
            }
            $startTime->addMinutes(30);
        }

        return $allTimeSlots;
    }

}
