<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - Hillside Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 12px; margin: 0; padding: 10px; }
            .container { width: 80mm !important; max-width: 80mm !important; }
            .receipt-container { border: none !important; box-shadow: none !important; }
        }
        
        body { 
            font-family: 'Courier New', monospace;
            font-size: 14px;
            background: white;
            margin: 0;
            padding: 20px;
        }
        
        .receipt-container {
            width: 80mm;
            margin: 0 auto;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header { 
            text-align: center; 
            border-bottom: 2px dashed #000; 
            padding-bottom: 10px; 
            margin-bottom: 15px; 
        }
        
        .item-row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 4px; 
            padding: 2px 0;
        }
        
        .total-row { 
            border-top: 2px dashed #000; 
            padding-top: 10px; 
            margin-top: 10px; 
            font-weight: bold; 
        }
        
        .footer { 
            text-align: center; 
            margin-top: 20px; 
            font-size: 11px; 
            color: #666;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }
        
        .section-title {
            font-weight: bold;
            margin: 10px 0 5px 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="receipt-container">
            <!-- Header -->
            <div class="header">
                <h4 class="mb-1" style="font-weight: bold;">HILLSIDE LAUNDRY SHOP</h4>
                <p class="mb-1" style="font-size: 12px;">Professional Laundry Services</p>
                <div style="border-top: 1px dashed #ccc; margin: 8px 0;"></div>
                <small><strong>Order #:</strong> {{ $order->order_number }}</small>
                <br>
                <small><strong>Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</small>
            </div>

            <!-- Customer Info -->
            @if($order->customer)
            <div class="mb-3">
                <div class="section-title">CUSTOMER INFORMATION</div>
                <strong>Name:</strong> {{ $order->customer->first_name }} {{ $order->customer->last_name }}<br>
                <strong>Type:</strong> {{ ucfirst($order->customer->customer_type) }}
            </div>
            @endif

            <!-- Service Info -->
            <div class="mb-3">
                <div class="section-title">SERVICE DETAILS</div>
                <strong>Service:</strong> {{ $order->service->service_type }}<br>
                <strong>Service type:</strong> {{ ucfirst(str_replace('_', ' ', $order->service_mode)) }}<br>
                <strong>Loads:</strong> {{ $order->number_of_loads }}
            </div>

            <!-- Items Section -->
            <div class="mb-3">
                <div class="section-title">ORDER ITEMS</div>
                
                <!-- Service -->
                <div class="item-row">
                    <span>{{ $order->service->service_type }} ({{ $order->number_of_loads }} loads)</span>
                    <span>₱{{ number_format($order->service->price_per_load * $order->number_of_loads, 2) }}</span>
                </div>

                <!-- Products -->
                @foreach($order->items as $item)
                <div class="item-row">
                    <span>{{ $item->item_name }} x{{ $item->quantity }}</span>
                    <span>₱{{ number_format($item->amount, 2) }}</span>
                </div>
                @endforeach

                <!-- Addons -->
                @foreach($order->addons as $addon)
                <div class="item-row">
                    <span>{{ $addon->addon->name }} x{{ $addon->quantity }}</span>
                    <span>₱{{ number_format($addon->amount, 2) }}</span>
                </div>
                @endforeach

                <!-- Tracking Items -->
                @if($order->orderDetails->count() > 0)
                <div class="mt-3">
                    <div class="section-title">TRACKING ITEMS</div>
                    @foreach($order->orderDetails as $detail)
                    <div class="item-row">
                        <span>{{ ucfirst(str_replace('_', ' ', $detail->item_type)) }} x{{ $detail->quantity }}</span>
                        <span class="text-muted">---</span>
                    </div>
                    @if($detail->notes)
                    <div class="small text-muted" style="padding-left: 10px;">Note: {{ $detail->notes }}</div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Totals Section -->
            <div>
                <div class="section-title">PAYMENT SUMMARY</div>
                <div class="item-row">
                    <span>Subtotal:</span>
                    <span>₱{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="item-row">
                    <span>Tax (12%):</span>
                    <span>₱{{ number_format($order->tax, 2) }}</span>
                </div>
                <div class="item-row total-row">
                    <span><strong>TOTAL AMOUNT:</strong></span>
                    <span><strong>₱{{ number_format($order->total, 2) }}</strong></span>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p class="mb-1">Thank you for choosing Hillside Laundry!</p>
                <p class="mb-1">Please present this receipt when claiming</p>
                <p class="mb-0"><strong>Status:</strong> {{ strtoupper($order->status) }}</p>
                <p class="mt-2 small">Contact: Your Laundry Shop Number</p>
            </div>
        </div>

        <!-- Action Buttons - Hidden when printing -->
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm me-2">
                🖨️ Print Receipt
            </button>
            <a href="{{ route('pos.receipt.download', $order->id) }}" class="btn btn-success btn-sm me-2">
                📄 Download PDF
            </a>
            <a href="{{ route('pos.index') }}" class="btn btn-secondary btn-sm">
                ← Back to POS
            </a>
        </div>
    </div>

    <script>
        // Auto-print if URL has autoprint parameter
        @if(request()->has('autoprint'))
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
        @endif
    </script>
</body>
</html>