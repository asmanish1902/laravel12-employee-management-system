<?php

namespace App\Http\Controllers;

use App\Services\EmployeeServices;

class DashboardController extends Controller
{
    public function __construct(private EmployeeServices $employeeService) {}

    public function index()
    {
        $stats = $this->employeeService->getStats();

        // Prepare arrays for Chart.js
        $chartData = [
            'labels' => ['Active Employees', 'Trashed Bin'],
            'counts' => [$stats['employees'], $stats['deleted_employees']],
            'financials' => [$stats['salary'], $stats['average_salary']]
        ];

        return view('dashboard', compact('stats', 'chartData'));
    }
}
