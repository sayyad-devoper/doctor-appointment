<x-guest-layout>

    <table style="width: 80%; margin: auto; background-color: #f8f9fa; padding: 20px; border: 1px solid #ddd; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
        <tr>
            <td style="text-align: center;">
                <h1 style="color: #007bff; margin-bottom: 1rem;">Hello!</h1>
                <p>This is a notification message for your Appointment Request.</p>
            </td>
        </tr>
        <tr>
            <td>
                <table style="width: 100%; border-spacing: 0; border-collapse: collapse;">
                    <!-- Headings Column -->
                    <tr>
                        <td style="padding: 8px; text-align: left; font-weight: bold; color: #333; width: 40%;">Employee Name:</td>
                        <td style="padding: 8px; text-align: left; color: #555;">{{ $appointment->user->name }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px; text-align: left; font-weight: bold; color: #333;">Employee ID:</td>
                        <td style="padding: 8px; text-align: left; color: #555;">{{ $appointment->user->id }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px; text-align: left; font-weight: bold; color: #333;">Service:</td>
                        <td style="padding: 8px; text-align: left; color: #555;">{{ $appointment->service->name }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px; text-align: left; font-weight: bold; color: #333;">Appointment Date:</td>
                        <td style="padding: 8px; text-align: left; color: #555;">{{ $appointment->date->format('Y-m-d') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px; text-align: left; font-weight: bold; color: #333;">Appointment Time:</td>
                        <td style="padding: 8px; text-align: left; color: #555;">{{ $appointment->time }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px; text-align: left; font-weight: bold; color: #333;">Request Status:</td>
                        <td style="padding: 8px; text-align: left;">{!! \App\Helpers\StatusHelper::getStatusBadge($appointment->status->getLabel()) !!}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="text-align: center; margin-top: 20px;">
                <p>Thank you for using our application!</p>
            </td>
        </tr>
    </table>
</x-guest-layout>
