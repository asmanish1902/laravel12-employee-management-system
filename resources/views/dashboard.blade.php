<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen text-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        Dashboard
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Overview of your workforce metrics, compensation analytics, and data composition.
                    </p>
                </div>

                <a href="{{ route('employees.index') }}"
                    class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-medium text-sm px-5 py-2.5 rounded-xl transition duration-150 shadow-sm gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Manage Employees
                </a>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 mb-8 relative overflow-hidden bg-gradient-to-r from-white to-indigo-50/20">
                <div class="relative z-10">
                    <h2 class="text-xl font-bold text-gray-900">
                        Welcome Back, {{ auth()->user()->name }}!
                    </h2>
                    <p class="text-gray-500 text-sm mt-1 max-w-xl">
                        Here's a quick look at your organization's current headcount, compensation statistics, and active operations today.
                    </p>
                </div>
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-50 rounded-full blur-2xl opacity-60"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Total Employees
                        </h2>
                        <div class="p-2.5 rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-gray-900 mt-4 tracking-tight">
                        {{ $stats['employees'] ?? 0 }}
                    </p>
                </div>

                <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Total Payroll
                        </h2>
                        <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-gray-900 mt-4 tracking-tight font-mono">
                        ₹{{ number_format($stats['salary'] ?? 0, 2) }}
                    </p>
                </div>

                <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Avg. Salary
                        </h2>
                        <div class="p-2.5 rounded-xl bg-amber-50 text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-gray-900 mt-4 tracking-tight font-mono">
                        ₹{{ number_format($stats['average_salary'] ?? 0, 2) }}
                    </p>
                </div>

                <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Trashed Bin
                        </h2>
                        <div class="p-2.5 rounded-xl bg-rose-50 text-rose-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-gray-900 mt-4 tracking-tight">
                        {{ $stats['deleted_employees'] ?? 0 }}
                    </p>
                </div>

            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-400 mb-4">
                        Payroll vs Avg Salary (INR)
                    </h3>
                    <div class="relative h-64">
                        <canvas id="salaryBarChart"></canvas>
                    </div>
                </div>

                <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-400 mb-4">
                        Staff Composition
                    </h3>
                    <div class="relative h-64 flex justify-center">
                        <canvas id="statusPieChart"></canvas>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Clean dynamic backend serialization via Blade compiler
        const chartLabels = @json($chartData['labels']);
        const employeeCounts = @json($chartData['counts']);
        const financialValues = @json($chartData['financials']);

        // 1. Initialize Salary Distribution Bar Chart Engine
        const barCtx = document.getElementById('salaryBarChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Total Payroll', 'Average Salary'],
                datasets: [{
                    label: 'Amount (₹)',
                    data: financialValues,
                    backgroundColor: ['rgba(16, 185, 129, 0.15)', 'rgba(245, 158, 11, 0.15)'],
                    borderColor: ['rgb(16, 185, 129)', 'rgb(245, 158, 11)'],
                    borderWidth: 2,
                    borderRadius: 8,
                    barThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // 2. Initialize Employee Distribution Pie Chart Engine
        const pieCtx = document.getElementById('statusPieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: chartLabels,
                datasets: [{
                    data: employeeCounts,
                    backgroundColor: ['rgb(99, 102, 241)', 'rgb(244, 63, 94)'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 25,
                            font: {
                                weight: 500
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>