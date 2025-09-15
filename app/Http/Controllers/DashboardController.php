<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        return view('welcome'); // landing page
    }

    public function hodDashboard() {
        return "HOD Dashboard - Manage staff and reports";
    }

    public function nurseDashboard() {
        return "Nurse Dashboard - View appointments";
    }

    public function studentDashboard() {
        return "Student Dashboard - Book appointments";
    }
}
