<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\PosOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->get('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', Carbon::now()->format('Y-m-d'));
        $serviceMode = $request->get('service_mode', '');
        $customerType = $request->get('customer_type', '');

        $ordersQuery = PosOrder::with('customer');

        if ($fromDate && $toDate) {
            $ordersQuery->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        }

        if ($serviceMode) {
            $ordersQuery->where('service_mode', $serviceMode);
        }

        if ($customerType) {
            $ordersQuery->whereHas('customer', function($query) use ($customerType) {
                $query->where('customer_type', $customerType);
            });
        }

        $customersCount = Customer::count();
        $productsCount = Product::count();
        $servicesCount = Service::count();
        $totalSales = $ordersQuery->sum('total');
        
        $todaySales = PosOrder::whereDate('created_at', today())->sum('total');

        // ✅ Use fromDate filter to determine month/year for sales
        $filterMonth = Carbon::parse($fromDate)->month;
        $filterYear = Carbon::parse($fromDate)->year;
        $monthSales = PosOrder::whereMonth('created_at', $filterMonth)
                            ->whereYear('created_at', $filterYear)
                            ->sum('total');

        $pendingOrders = PosOrder::where('status', 'pending')->count();
        $lowStockProducts = Product::whereColumn('quantity', '<=', 'critical_quantity')->count();

        // KPI Chart Data - Last 7 days sales trend
        $salesTrend = [];
        $salesLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $salesLabels[] = $date->format('M d');
            $salesTrend[] = PosOrder::whereDate('created_at', $date)->sum('total');
        }

        // Service distribution (only valid service modes)
        $serviceStats = PosOrder::selectRaw('service_mode, COUNT(*) as count, SUM(total) as revenue')
            ->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
            ->whereIn('service_mode', ['drop_off', 'self_service', 'walk_in'])
            ->groupBy('service_mode')
            ->get();

        // Order status breakdown
        $statusStats = PosOrder::selectRaw('status, COUNT(*) as count')
            ->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
            ->groupBy('status')
            ->get();

        // Payment method breakdown (only cash)
        $paymentStats = PosOrder::selectRaw('payment_method, SUM(total) as revenue')
            ->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
            ->where('payment_method', 'cash')
            ->groupBy('payment_method')
            ->get();

        // Top products sold
        $topProducts = DB::table('pos_order_items')
            ->select('item_name', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(amount) as total_revenue'))
            ->groupBy('item_name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'customersCount',
            'productsCount', 
            'servicesCount',
            'totalSales',
            'todaySales',
            'monthSales',
            'pendingOrders',
            'lowStockProducts',
            'fromDate',
            'toDate',
            'serviceMode',
            'customerType',
            'salesTrend',
            'salesLabels',
            'serviceStats',
            'statusStats',
            'paymentStats',
            'topProducts'
        ));
    }
}
