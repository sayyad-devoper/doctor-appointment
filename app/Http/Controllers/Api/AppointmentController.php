<?php

namespace App\Http\Controllers\Api;

use App\Actions\NewAppointmentNotificationAction;
use App\Actions\SalaryCertificateRequestNotificationAction;
use App\Enums\AppointmentStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use function Illuminate\Support\defer;

class AppointmentController extends Controller
{
    public function getNewAppointments(): JsonResponse
    {
        $appointments = Appointment::where('status', AppointmentStatus::New)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($appointments);
    }

    public function getScheduledAppointments(): JsonResponse
    {
        $appointments = Appointment::whereIn('status', [AppointmentStatus::Scheduled, AppointmentStatus::Rescheduled])
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        return response()->json($appointments);
    }

    public function getCancelledAppointments(): JsonResponse
    {
        $appointments = Appointment::where('status', AppointmentStatus::Cancelled)
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json($appointments);
    }

    public function getServices(): JsonResponse
    {
        $services = Service::select('id', 'name')->get();
        return response()->json($services);
    }

    public function getPatients(): JsonResponse
    {
        $patients = User::where('role', 'patient')->select('id', 'name')->get();
        return response()->json($patients);
    }

    public function createAppointment(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
        ]);

        $appointment = Appointment::create([
            'user_id' => $request->user_id,
            'service_id' => $request->service_id,
            'date' => Carbon::parse($request->date)->format('Y-m-d'),
            'time' => $request->time,
            'status' => AppointmentStatus::New,
        ]);

        User::where('role', Role::Admin)->get()->each(function ($user) use ($appointment) {
            defer(fn() => app(NewAppointmentNotificationAction::class)->handle($appointment,
                $user->email, $user));
        });

        return response()->json($appointment, 201);
    }


    public function updateAppointmentStatus(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'required|exists:appointments,id',
            'status' => 'required|in:'.implode(',', array_column(AppointmentStatus::cases(), 'value')),
            'date' => 'nullable|date',
            'time' => 'nullable|date_format:H:i',
        ]);

        $appointment = Appointment::find($request->id);

        $appointment->status = $request->status;

        if ($request->has('date')) {
            $appointment->date = $request->date;
        }

        if ($request->has('time')) {
            $appointment->time = $request->time;
        }

        $appointment->save();

        defer(fn() => app(NewAppointmentNotificationAction::class)->handle($appointment,
            $appointment->user->email, $appointment->user));

        return response()->json($appointment);
    }

    public function getAppointmentStatuses(): JsonResponse
    {
        $statuses = collect(AppointmentStatus::cases())->map(function ($status) {
            return [
                'value' => $status->value,
                'label' => $status->getLabel(),
                'color' => $status->getColor(),
            ];
        });

        return response()->json($statuses);
    }

    public function availableTimeSlots(Request $request)
    {
        $date = $request->get('date');

        $allTimeSlots = Appointment::getAvailableTimeSlots($date);

        return response()->json($allTimeSlots);
    }

}
