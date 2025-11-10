<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Dental') }}</title>

    <style>
        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 14px;
            font-weight: 500;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 4px;
        }

        .badge-warning {
            background-color: #ffc107; /* Yellow */
            color: #212529; /* Dark text */
        }

        .badge-success {
            background-color: #28a745; /* Green */
            color: #fff; /* White text */
        }

        .badge-danger {
            background-color: #dc3545; /* Red */
            color: #fff; /* White text */
        }

        .badge-secondary {
            background-color: #6c757d; /* Gray */
            color: #fff; /* White text */
        }
    </style>
</head>

<body class="account-page">

<!-- Main Wrapper -->
<div class="main-wrapper">

    {{ $slot }}

</div>
<!-- /Main Wrapper -->

</body>

</html>
