<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class PatientServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return response()->json(['services' => $services], 200);
    }
}
