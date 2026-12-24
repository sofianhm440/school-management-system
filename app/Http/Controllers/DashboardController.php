<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassSection;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_classes' => ClassSection::count(),
            'total_invoices' => Invoice::count(),
        ];

        return response()->json([
            'statistics' => $statistics,
        ]);
    }
}
