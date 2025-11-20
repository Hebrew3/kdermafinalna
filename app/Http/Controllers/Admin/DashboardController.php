<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Get current month and year
        $currentMonth = now()->format('Y-m');
        $lastMonth = now()->subMonth()->format('Y-m');

        // User Statistics
        $totalUsers = User::count();
        $totalClients = User::where('role', 'client')->count();
        $totalStaff = User::whereIn('role', ['nurse', 'aesthetician'])->count();
        $newClientsThisMonth = User::where('role', 'client')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Service Statistics
        $totalServices = Service::count();
        $activeServices = Service::active()->count();
        $featuredServices = Service::active()->featured()->count();

        // Appointment Statistics
        $totalAppointments = Appointment::count();
        $todayAppointments = Appointment::whereDate('appointment_date', today())->count();
        $thisMonthAppointments = Appointment::whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $confirmedAppointments = Appointment::where('status', 'confirmed')->count();

        // Revenue Statistics
        $totalRevenue = Appointment::where('status', 'completed')->sum('total_amount');
        $thisMonthRevenue = Appointment::where('status', 'completed')
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->sum('total_amount');
        $lastMonthRevenue = Appointment::where('status', 'completed')
            ->whereMonth('appointment_date', now()->subMonth()->month)
            ->whereYear('appointment_date', now()->subMonth()->year)
            ->sum('total_amount');

        // Calculate revenue growth
        $revenueGrowth = 0;
        if ($lastMonthRevenue > 0) {
            $revenueGrowth = (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100;
        }

        // Recent Appointments
        $recentAppointments = Appointment::with(['client', 'service', 'staff'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Today's Appointments
        $todayAppointmentsList = Appointment::with(['client', 'service', 'staff'])
            ->whereDate('appointment_date', today())
            ->orderByRaw('CAST(appointment_time AS TIME)')
            ->get();

        // Popular Services (by appointment count)
        $popularServices = Service::withCount(['appointments' => function($query) {
                $query->where('status', 'completed');
            }])
            ->orderBy('appointments_count', 'desc')
            ->limit(5)
            ->get();

        // Monthly Revenue Chart Data (last 6 months)
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Appointment::where('status', 'completed')
                ->whereMonth('appointment_date', $date->month)
                ->whereYear('appointment_date', $date->year)
                ->sum('total_amount');
            
            $monthlyRevenue[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue
            ];
        }

        // Appointment Status Distribution
        $appointmentStatusData = Appointment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $stats = [
            'users' => [
                'total' => $totalUsers,
                'clients' => $totalClients,
                'staff' => $totalStaff,
                'new_clients_this_month' => $newClientsThisMonth,
            ],
            'services' => [
                'total' => $totalServices,
                'active' => $activeServices,
                'featured' => $featuredServices,
            ],
            'appointments' => [
                'total' => $totalAppointments,
                'today' => $todayAppointments,
                'this_month' => $thisMonthAppointments,
                'pending' => $pendingAppointments,
                'confirmed' => $confirmedAppointments,
            ],
            'revenue' => [
                'total' => $totalRevenue,
                'this_month' => $thisMonthRevenue,
                'last_month' => $lastMonthRevenue,
                'growth' => $revenueGrowth,
            ],
        ];

        return view('dashboards.admin', compact(
            'stats',
            'recentAppointments',
            'todayAppointmentsList',
            'popularServices',
            'monthlyRevenue',
            'appointmentStatusData'
        ));
    }
}
