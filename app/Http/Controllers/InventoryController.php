<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Product;
use App\Models\InventoryUsage;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryController extends Controller
{
    public function page()
    {
        $services = Service::active()->get();
        $products = Product::active()->get();
        
        // Get archived items count for the badge
        $archivedServicesCount = Service::archived()->count();
        $archivedProductsCount = Product::archived()->count();

        return view('inventory.index', compact('services', 'products', 'archivedServicesCount', 'archivedProductsCount'));
    }

    public function archived()
    {
        $archivedServices = Service::archived()->get();
        $archivedProducts = Product::archived()->get();

        return view('inventory.archived', compact('archivedServices', 'archivedProducts'));
    }

    public function usageReport(Request $request)
    {
        $fromDate = $request->get('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', Carbon::now()->format('Y-m-d'));

        // Get inventory usage with product details
        $usageData = InventoryUsage::with(['product', 'posOrderItem.order'])
            ->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
            ->get()
            ->groupBy('product_id')
            ->map(function ($usages) {
                $product = $usages->first()->product;
                $totalQuantity = $usages->sum('quantity_used');
                
                return [
                    'product_name' => $product->name ?? 'N/A',
                    'brand' => $product->brand ?? 'N/A',
                    'unit' => $product->unit ?? 'pcs',
                    'total_quantity_used' => $totalQuantity,
                    'buy_price' => $product->buy_price ?? 0,
                    'unit_price' => $product->price ?? 0,
                    'total_cost' => $totalQuantity * ($product->buy_price ?? 0),
                    'total_value' => $totalQuantity * ($product->price ?? 0),
                    'usage_count' => $usages->count(),
                ];
            })
            ->sortByDesc('total_quantity_used')
            ->values();

        $totalCost = $usageData->sum('total_cost');
        $totalValue = $usageData->sum('total_value');
        $totalQuantity = $usageData->sum('total_quantity_used');

        if ($request->get('export') === 'pdf') {
            $pdf = Pdf::loadView('inventory.usage-report-pdf', compact(
                'usageData', 
                'fromDate', 
                'toDate', 
                'totalCost', 
                'totalValue', 
                'totalQuantity'
            ));
            return $pdf->download('inventory-usage-report-' . now()->format('Y-m-d') . '.pdf');
        }

        return response()->json([
            'data' => $usageData,
            'summary' => [
                'total_cost' => $totalCost,
                'total_value' => $totalValue,
                'total_quantity' => $totalQuantity,
                'from_date' => $fromDate,
                'to_date' => $toDate,
            ]
        ]);
    }
}