<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\InventoryItem;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Display analytics dashboard.
     */
    public function index(Request $request)
    {
        $period = $request->get('period', '30'); // Default to 30 days
        $startDate = now()->subDays($period);
        $endDate = now();

        // Revenue Analytics
        $revenueData = $this->getRevenueAnalytics($startDate, $endDate);
        
        // Appointment Analytics
        $appointmentData = $this->getAppointmentAnalytics($startDate, $endDate);
        
        // Service Analytics
        $serviceData = $this->getServiceAnalytics($startDate, $endDate);
        
        // Client Analytics
        $clientData = $this->getClientAnalytics($startDate, $endDate);
        
        // Staff Performance
        $staffData = $this->getStaffAnalytics($startDate, $endDate);
        
        // Inventory Analytics
        $inventoryData = $this->getInventoryAnalytics();

        // Monthly trends (last 12 months)
        $monthlyTrends = $this->getMonthlyTrends();

        // Staff Scheduling Analytics (Services completed by each staff member)
        $staffSchedulingData = $this->getStaffSchedulingAnalytics($startDate, $endDate);

        // Services Monthly Analytics (Highest demand per month)
        $servicesMonthlyData = $this->getServicesMonthlyAnalytics();

        // Product Sales Analytics (Top-selling products and reorder alerts)
        $productSalesData = $this->getProductSalesAnalytics($startDate, $endDate);

        // Sales list + analytics (for unified sales & analytics tab)
        [$sales, $salesAnalytics, $salesFilterState] = $this->getSalesData($request);

        return view('admin.analytics.index', compact(
            'revenueData',
            'appointmentData',
            'serviceData',
            'clientData',
            'staffData',
            'inventoryData',
            'monthlyTrends',
            'staffSchedulingData',
            'servicesMonthlyData',
            'productSalesData',
            'sales',
            'salesAnalytics',
            'salesFilterState',
            'period'
        ));
    }

    /**
     * Build paginated sales list and analytics summary for unified view.
     */
    private function getSalesData(Request $request)
    {
        $defaultStart = now()->subDays(30)->format('Y-m-d');
        $defaultEnd = now()->format('Y-m-d');

        $filters = [
            'start_date' => $request->input('start_date', $defaultStart),
            'end_date' => $request->input('end_date', $defaultEnd),
            'status' => $request->input('status', ''),
            'payment_method' => $request->input('payment_method', ''),
            'search' => $request->input('search', ''),
        ];

        $salesQuery = Sale::with(['user', 'client', 'items'])
            ->whereBetween('created_at', [
                Carbon::parse($filters['start_date'])->startOfDay(),
                Carbon::parse($filters['end_date'])->endOfDay(),
            ]);

        if ($filters['status']) {
            $salesQuery->where('status', $filters['status']);
        }

        if ($filters['payment_method']) {
            $salesQuery->where('payment_method', $filters['payment_method']);
        }

        if ($filters['search']) {
            $salesQuery->where('sale_number', 'like', '%' . $filters['search'] . '%');
        }

        $sales = $salesQuery->orderByDesc('created_at')->paginate(15)->withQueryString();

        $salesAnalytics = $this->calculateSalesAnalytics($filters['start_date'], $filters['end_date']);

        return [$sales, $salesAnalytics, $filters];
    }

    /**
     * Get revenue analytics data.
     */
    private function getRevenueAnalytics($startDate, $endDate)
    {
        $totalRevenue = Appointment::where('status', 'completed')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->sum('total_amount');

        $previousPeriodRevenue = Appointment::where('status', 'completed')
            ->whereBetween('appointment_date', [
                $startDate->copy()->subDays($endDate->diffInDays($startDate)),
                $startDate
            ])
            ->sum('total_amount');

        $revenueGrowth = $previousPeriodRevenue > 0 
            ? (($totalRevenue - $previousPeriodRevenue) / $previousPeriodRevenue) * 100 
            : 0;

        // Daily revenue for chart
        $dailyRevenue = Appointment::where('status', 'completed')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(appointment_date) as date'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Average order value
        $avgOrderValue = Appointment::where('status', 'completed')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->avg('total_amount');

        return [
            'total_revenue' => $totalRevenue,
            'previous_revenue' => $previousPeriodRevenue,
            'growth_percentage' => round($revenueGrowth, 2),
            'daily_revenue' => $dailyRevenue,
            'avg_order_value' => $avgOrderValue,
        ];
    }

    /**
     * Get appointment analytics data.
     */
    private function getAppointmentAnalytics($startDate, $endDate)
    {
        $totalAppointments = Appointment::whereBetween('appointment_date', [$startDate, $endDate])->count();
        
        $completedAppointments = Appointment::where('status', 'completed')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->count();

        $cancelledAppointments = Appointment::where('status', 'cancelled')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->count();

        $noShowAppointments = Appointment::where('status', 'no_show')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->count();

        $completionRate = $totalAppointments > 0 
            ? ($completedAppointments / $totalAppointments) * 100 
            : 0;

        $cancellationRate = $totalAppointments > 0 
            ? ($cancelledAppointments / $totalAppointments) * 100 
            : 0;

        // Status distribution
        $statusDistribution = Appointment::whereBetween('appointment_date', [$startDate, $endDate])
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'total_appointments' => $totalAppointments,
            'completed_appointments' => $completedAppointments,
            'cancelled_appointments' => $cancelledAppointments,
            'no_show_appointments' => $noShowAppointments,
            'completion_rate' => round($completionRate, 2),
            'cancellation_rate' => round($cancellationRate, 2),
            'status_distribution' => $statusDistribution,
        ];
    }

    /**
     * Get service analytics data.
     */
    private function getServiceAnalytics($startDate, $endDate)
    {
        $popularServices = Service::withCount(['appointments' => function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('appointment_date', [$startDate, $endDate]);
            }])
            ->having('appointments_count', '>', 0)
            ->orderBy('appointments_count', 'desc')
            ->limit(10)
            ->get();

        $serviceRevenue = Service::select('services.id', 'services.name', 'services.price', 'services.duration')
            ->selectRaw('SUM(appointments.total_amount) as revenue')
            ->selectRaw('COUNT(appointments.id) as booking_count')
            ->join('appointments', 'services.id', '=', 'appointments.service_id')
            ->where('appointments.status', 'completed')
            ->whereBetween('appointments.appointment_date', [$startDate, $endDate])
            ->groupBy('services.id', 'services.name', 'services.price', 'services.duration')
            ->orderBy('revenue', 'desc')
            ->limit(10)
            ->get();

        return [
            'popular_services' => $popularServices,
            'service_revenue' => $serviceRevenue,
        ];
    }

    /**
     * Get client analytics data.
     */
    private function getClientAnalytics($startDate, $endDate)
    {
        $totalClients = User::where('role', 'client')->count();
        
        $newClients = User::where('role', 'client')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $activeClients = User::where('role', 'client')
            ->whereHas('clientAppointments', function($query) use ($startDate, $endDate) {
                $query->whereBetween('appointment_date', [$startDate, $endDate]);
            })
            ->count();

        $topClients = User::select('users.id', 'users.first_name', 'users.middle_name', 'users.last_name', 'users.email')
            ->where('role', 'client')
            ->withSum(['clientAppointments' => function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('appointment_date', [$startDate, $endDate]);
            }], 'total_amount')
            ->withCount(['clientAppointments' => function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('appointment_date', [$startDate, $endDate]);
            }])
            ->having('client_appointments_sum_total_amount', '>', 0)
            ->orderBy('client_appointments_sum_total_amount', 'desc')
            ->limit(10)
            ->get();

        return [
            'total_clients' => $totalClients,
            'new_clients' => $newClients,
            'active_clients' => $activeClients,
            'top_clients' => $topClients,
        ];
    }

    /**
     * Get staff analytics data.
     */
    private function getStaffAnalytics($startDate, $endDate)
    {
        $staffPerformance = User::select('users.id', 'users.first_name', 'users.middle_name', 'users.last_name', 'users.email', 'users.role')
            ->whereIn('role', ['nurse', 'aesthetician'])
            ->withCount(['staffAppointments' => function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('appointment_date', [$startDate, $endDate]);
            }])
            ->withSum(['staffAppointments' => function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('appointment_date', [$startDate, $endDate]);
            }], 'total_amount')
            ->orderBy('staff_appointments_sum_total_amount', 'desc')
            ->get();

        return [
            'staff_performance' => $staffPerformance,
        ];
    }

    /**
     * Get inventory analytics data.
     */
    private function getInventoryAnalytics()
    {
        $totalItems = InventoryItem::active()->count();
        $lowStockItems = InventoryItem::active()->needsReordering()->count();
        $outOfStockItems = InventoryItem::active()->outOfStock()->count();
        $expiringSoonItems = InventoryItem::active()->expiringSoon()->count();
        $totalInventoryValue = InventoryItem::active()->sum(DB::raw('current_stock * cost_price'));

        $categoryDistribution = InventoryItem::active()
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        return [
            'total_items' => $totalItems,
            'low_stock_items' => $lowStockItems,
            'out_of_stock_items' => $outOfStockItems,
            'expiring_soon_items' => $expiringSoonItems,
            'total_inventory_value' => $totalInventoryValue,
            'category_distribution' => $categoryDistribution,
        ];
    }

    /**
     * Get monthly trends data.
     */
    private function getMonthlyTrends()
    {
        $trends = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();
            
            $revenue = Appointment::where('status', 'completed')
                ->whereBetween('appointment_date', [$startOfMonth, $endOfMonth])
                ->sum('total_amount');
                
            $appointments = Appointment::whereBetween('appointment_date', [$startOfMonth, $endOfMonth])
                ->count();
                
            $newClients = User::where('role', 'client')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->count();
            
            $trends[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue,
                'appointments' => $appointments,
                'new_clients' => $newClients,
            ];
        }
        
        return $trends;
    }

    /**
     * Get staff scheduling analytics (services completed by each staff member).
     */
    private function getStaffSchedulingAnalytics($startDate, $endDate)
    {
        $staffServices = User::select('users.id', 'users.first_name', 'users.middle_name', 'users.last_name', 'users.role')
            ->whereIn('role', ['nurse', 'aesthetician'])
            ->withCount(['staffAppointments' => function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('appointment_date', [$startDate, $endDate]);
            }])
            ->orderBy('staff_appointments_count', 'desc')
            ->get();

        return [
            'staff' => $staffServices->map(function($staff) {
                return $staff->name . ' (' . ucfirst($staff->role) . ')';
            })->toArray(),
            'services_completed' => $staffServices->pluck('staff_appointments_count')->toArray(),
        ];
    }

    /**
     * Get services monthly analytics (highest demand per month).
     */
    private function getServicesMonthlyAnalytics()
    {
        $months = [];
        $servicesData = [];

        // Get last 6 months
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();
            
            $months[] = $date->format('M Y');

            // Get service counts for this month
            $serviceCounts = Service::select('services.id', 'services.name')
                ->withCount(['appointments' => function($query) use ($startOfMonth, $endOfMonth) {
                    $query->where('status', 'completed')
                          ->whereBetween('appointment_date', [$startOfMonth, $endOfMonth]);
                }])
                ->having('appointments_count', '>', 0)
                ->orderBy('appointments_count', 'desc')
                ->limit(10)
                ->get();

            $servicesData[] = [
                'month' => $date->format('M Y'),
                'services' => $serviceCounts->pluck('name')->toArray(),
                'counts' => $serviceCounts->pluck('appointments_count')->toArray(),
            ];
        }

        // Get top services across all months
        $topServices = Service::select('services.id', 'services.name')
            ->withCount(['appointments' => function($query) {
                $query->where('status', 'completed')
                      ->whereBetween('appointment_date', [now()->subMonths(6)->startOfMonth(), now()->endOfMonth()]);
            }])
            ->having('appointments_count', '>', 0)
            ->orderBy('appointments_count', 'desc')
            ->limit(10)
            ->get();

        return [
            'months' => $months,
            'services_data' => $servicesData,
            'top_services' => $topServices->pluck('name')->toArray(),
            'top_services_counts' => $topServices->pluck('appointments_count')->toArray(),
        ];
    }

    /**
     * Get product sales analytics (top-selling products and reorder alerts).
     */
    private function getProductSalesAnalytics($startDate, $endDate)
    {
        // Get top-selling products from sales
        $topProducts = SaleItem::select('sale_items.inventory_item_id', 'sale_items.item_name', 'sale_items.item_sku')
            ->selectRaw('SUM(sale_items.quantity) as total_quantity_sold')
            ->selectRaw('SUM(sale_items.total) as total_revenue')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->whereBetween('sales.created_at', [$startDate, $endDate])
            ->groupBy('sale_items.inventory_item_id', 'sale_items.item_name', 'sale_items.item_sku')
            ->orderBy('total_quantity_sold', 'desc')
            ->limit(10)
            ->get();

        // Get products that need reordering (low stock)
        $reorderAlerts = InventoryItem::active()
            ->where(function($query) {
                $query->whereColumn('current_stock', '<=', 'minimum_stock')
                      ->orWhere('current_stock', '<=', 0);
            })
            ->orderBy('current_stock', 'asc')
            ->get()
            ->map(function($item) {
                return [
                    'name' => $item->name,
                    'sku' => $item->sku,
                    'current_stock' => $item->current_stock,
                    'minimum_stock' => $item->minimum_stock,
                    'needed' => max(0, $item->minimum_stock - $item->current_stock),
                ];
            });

        // Get monthly product sales trend
        $monthlyProductSales = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();

            $monthlySales = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->where('sales.status', 'completed')
                ->whereBetween('sales.created_at', [$startOfMonth, $endOfMonth])
                ->sum('sale_items.quantity');

            $monthlyProductSales[] = [
                'month' => $date->format('M Y'),
                'quantity' => $monthlySales ?? 0,
            ];
        }

        return [
            'top_products' => $topProducts->pluck('item_name')->toArray(),
            'top_products_quantities' => $topProducts->pluck('total_quantity_sold')->toArray(),
            'top_products_revenue' => $topProducts->pluck('total_revenue')->toArray(),
            'reorder_alerts' => $reorderAlerts,
            'monthly_sales' => $monthlyProductSales,
        ];
    }

    /**
     * Sales analytics summary similar to legacy SalesController metrics.
     */
    private function calculateSalesAnalytics($startDate, $endDate)
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $sales = Sale::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $totalSales = $sales->count();
        $totalRevenue = $sales->sum('total_amount');
        $totalDiscount = $sales->sum('discount');
        $averageSale = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        $salesByPayment = $sales->groupBy('payment_method')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'total' => $group->sum('total_amount'),
                ];
            });

        $topProducts = SaleItem::whereHas('sale', function($query) use ($start, $end) {
                $query->where('status', 'completed')
                      ->whereBetween('created_at', [$start, $end]);
            })
            ->select('inventory_item_id', 'item_name',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(total) as total_revenue'))
            ->groupBy('inventory_item_id', 'item_name')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        $dailySales = Sale::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $salesByStaff = Sale::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->whereNotNull('user_id')
            ->with('user')
            ->get()
            ->groupBy('user_id')
            ->map(function ($group) {
                return [
                    'user' => $group->first()->user,
                    'count' => $group->count(),
                    'total' => $group->sum('total_amount'),
                ];
            })
            ->sortByDesc('total')
            ->take(10);

        return [
            'total_sales' => $totalSales,
            'total_revenue' => $totalRevenue,
            'total_discount' => $totalDiscount,
            'average_sale' => $averageSale,
            'sales_by_payment' => $salesByPayment,
            'top_products' => $topProducts,
            'daily_sales' => $dailySales,
            'sales_by_staff' => $salesByStaff,
        ];
    }

    /**
     * Export analytics data.
     */
    public function export(Request $request)
    {
        $period = $request->get('period', '30');
        $format = $request->get('format', 'csv');
        
        // Generate export data
        $data = $this->generateExportData($period);
        
        if ($format === 'pdf') {
            return $this->exportToPDF($data);
        }
        
        return $this->exportToCSV($data);
    }

    /**
     * Generate export data.
     */
    private function generateExportData($period)
    {
        $startDate = now()->subDays($period);
        $endDate = now();
        
        return [
            'revenue' => $this->getRevenueAnalytics($startDate, $endDate),
            'appointments' => $this->getAppointmentAnalytics($startDate, $endDate),
            'services' => $this->getServiceAnalytics($startDate, $endDate),
            'clients' => $this->getClientAnalytics($startDate, $endDate),
        ];
    }

    /**
     * Export to CSV.
     */
    private function exportToCSV($data)
    {
        $filename = 'analytics_' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Revenue data
            fputcsv($file, ['REVENUE ANALYTICS']);
            fputcsv($file, ['Total Revenue', '₱' . number_format($data['revenue']['total_revenue'], 2)]);
            fputcsv($file, ['Growth Percentage', $data['revenue']['growth_percentage'] . '%']);
            fputcsv($file, ['Average Order Value', '₱' . number_format($data['revenue']['avg_order_value'], 2)]);
            fputcsv($file, []);
            
            // Appointment data
            fputcsv($file, ['APPOINTMENT ANALYTICS']);
            fputcsv($file, ['Total Appointments', $data['appointments']['total_appointments']]);
            fputcsv($file, ['Completed Appointments', $data['appointments']['completed_appointments']]);
            fputcsv($file, ['Completion Rate', $data['appointments']['completion_rate'] . '%']);
            fputcsv($file, ['Cancellation Rate', $data['appointments']['cancellation_rate'] . '%']);
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export to PDF.
     */
    private function exportToPDF($data)
    {
        // This would require a PDF library like DomPDF
        // For now, return a simple response
        return response()->json(['message' => 'PDF export feature coming soon']);
    }
}
