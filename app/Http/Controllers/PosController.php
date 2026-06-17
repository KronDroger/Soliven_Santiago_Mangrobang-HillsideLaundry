<?php

namespace App\Http\Controllers;

use App\Models\PosOrder;
use App\Models\PosOrderItem;
use App\Models\PosOrderAddon;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Addon;
use App\Models\InventoryUsage;
use App\Models\Service;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class PosController extends Controller
{
    public function index()
    {
        $customers = Customer::where('available', true)->get();
        $services = Service::where('available', true)->get();
        $products = Product::where('available', true)->get();
        $addons = Addon::where('available', true)->get();
        
        return view('pos.index', compact('customers', 'services', 'products', 'addons'));
    }

    /**
     * Process checkout - FIXED PAYMENT STATUS VERSION
     */
    public function checkout(Request $request)
    {
        DB::beginTransaction();
        
        try {
            Log::info('Checkout started', $request->all());

            $validated = $request->validate([
                'customer_id' => 'nullable|exists:customers,id',
                'service_id' => 'required|exists:services,id',
                'service_mode' => 'required|in:drop_off,self_service,walk_in',
                'number_of_loads' => 'required|integer|min:1',
                'item_details' => 'array',
                'item_details.*.type' => 'sometimes|required|string',
                'item_details.*.quantity' => 'sometimes|required|integer|min:1',
                'item_details.*.notes' => 'nullable|string',
                'items' => 'array',
                'items.*.product_id' => 'required_with:items|exists:products,id',
                'items.*.quantity' => 'required_with:items|integer|min:1',
                'amount_paid' => 'required|numeric|min:0',
                'payment_method' => 'required|in:cash'
            ]);

            $service = Service::find($validated['service_id']);
            
            // Calculate service amount
            $serviceAmount = $validated['number_of_loads'] * $service->price_per_load;
            $subtotal = $serviceAmount;
            
            // Create the order first with CORRECT PAYMENT STATUS
            $order = PosOrder::create([
                'order_number' => 'ORD-' . Str::upper(Str::random(8)),
                'customer_id' => $validated['customer_id'] ?? null,
                'service_id' => $validated['service_id'],
                'service_mode' => $validated['service_mode'],
                'number_of_loads' => $validated['number_of_loads'],
                'unit_price' => $service->price_per_load,
                'subtotal' => $subtotal,
                'tax' => 0, // We'll calculate this later
                'total' => $subtotal,
                'status' => 'pending',
                'payment_status' => 'unpaid', // CHANGED FROM 'pending' to 'unpaid'
                'payment_method' => $validated['payment_method']
            ]);

            Log::info('Order created', ['order_id' => $order->id]);

            // Process item details (tracking items - no charge)
            if (isset($validated['item_details'])) {
                foreach ($validated['item_details'] as $itemDetail) {
                    OrderDetail::create([
                        'pos_order_id' => $order->id,
                        'item_type' => $itemDetail['type'],
                        'quantity' => $itemDetail['quantity'],
                        'notes' => $itemDetail['notes'] ?? null,
                    ]);
                }
                Log::info('Item details processed', ['count' => count($validated['item_details'])]);
            }

            // Process products (paid items)
            $productTotal = 0;
            if (isset($validated['items'])) {
                foreach ($validated['items'] as $itemData) {
                    $product = Product::find($itemData['product_id']);
                    $amount = $product->price * $itemData['quantity'];
                    
                    $orderItem = PosOrderItem::create([
                        'pos_order_id' => $order->id,
                        'item_name' => $product->name,
                        'quantity' => $itemData['quantity'],
                        'unit_price' => $product->price,
                        'amount' => $amount,
                    ]);

                    $productTotal += $amount;

                    // Update product inventory
                    $product->decrement('quantity', $itemData['quantity']);
                    if ($product->quantity <= $product->critical_quantity) {
                        $product->update(['available' => false]);
                    }

                    // Record inventory usage
                    InventoryUsage::create([
                        'product_id' => $product->id,
                        'pos_order_item_id' => $orderItem->id,
                        'quantity_used' => $itemData['quantity'],
                        'performed_by' => auth()->id(),
                    ]);
                }
                Log::info('Products processed', ['count' => count($validated['items']), 'total' => $productTotal]);
            }

            // Update order totals with products
            if ($productTotal > 0) {
                $subtotal += $productTotal;
            }

            // Calculate tax (12% VAT)
            $tax = $subtotal * 0.12;
            $total = $subtotal + $tax;

            // Final order update with correct totals AND PAYMENT STATUS
            $order->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'payment_status' => 'paid', // Cash payment received
                'paid_at' => now() // Record payment timestamp
            ]);

            Log::info('Order finalized', [
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total
            ]);

            DB::commit();

            return response()->json([
                'success' => true, 
                'order' => $order->load('customer', 'service', 'items', 'orderDetails'),
                'message' => 'Order created successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Error creating order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sales transactions for the modal
     */
    public function getSalesTransactions(Request $request)
    {
        try {
            $query = PosOrder::with(['customer', 'service', 'items.product'])
                ->where('status', '!=', 'cancelled')
                ->orderBy('created_at', 'desc');

            // Date filters
            if ($request->has('from_date') && $request->from_date) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }

            if ($request->has('to_date') && $request->to_date) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }

            // Payment method filter
            if ($request->has('payment_method') && $request->payment_method) {
                $query->where('payment_method', $request->payment_method);
            }

            $transactions = $query->get();

            // Calculate summary
            $summary = [
                'total_transactions' => $transactions->count(),
                'total_sales' => $transactions->sum('total'),
                'cash_sales' => $transactions->where('payment_method', 'cash')->sum('total'),
                'gcash_sales' => $transactions->where('payment_method', 'gcash')->sum('total'),
                'maya_sales' => $transactions->where('payment_method', 'maya')->sum('total'),
                'card_sales' => $transactions->where('payment_method', 'card')->sum('total'),
            ];

            return response()->json([
                'success' => true,
                'transactions' => $transactions,
                'summary' => $summary
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading transactions: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update order status from sales report
     */
    public function updateStatus(Request $request, PosOrder $order)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,claimed,cancelled'
        ]);

        try {
            $order->update([
                'status' => $request->status
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Order status updated to ' . $request->status . '!',
                'order' => $order->fresh(['customer', 'service'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Quick claim order method - ADD THIS MISSING METHOD
     */
    public function claimOrder(PosOrder $order)
    {
        try {
            $order->update([
                'status' => 'claimed',
                'payment_status' => 'claimed',
                'claimed_at' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Order marked as claimed successfully!',
                'order' => $order->fresh(['customer', 'service'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error claiming order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate printable receipt
     */
    public function receipt($orderId)
    {
        $order = PosOrder::with(['customer', 'service', 'items', 'addons.addon', 'orderDetails'])
                        ->findOrFail($orderId);

        return view('pos.receipt', compact('order'));
    }

    /**
     * Download PDF receipt
     */
    public function downloadReceipt($orderId)
    {
        $order = PosOrder::with(['customer', 'service', 'items', 'addons.addon', 'orderDetails'])
                        ->findOrFail($orderId);

        $pdf = Pdf::loadView('pos.receipt-pdf', compact('order'));
        
        return $pdf->download('receipt-' . $order->order_number . '.pdf');
    }

    /**
     * Print receipt (opens print dialog)
     */
    public function printReceipt($orderId)
    {
        $order = PosOrder::with(['customer', 'service', 'items', 'addons.addon', 'orderDetails'])
                        ->findOrFail($orderId);

        return view('pos.receipt-print', compact('order'));
    }

    /**
     * Store method for backward compatibility
     */
    public function store(Request $request)
    {
        return $this->checkout($request);
    }
}