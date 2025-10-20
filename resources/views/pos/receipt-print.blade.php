<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Receipt - {{ $order->order_number }}</title>
    <style>
        body { 
            font-family: 'Courier New', monospace;
            font-size: 11px;
            width: 80mm;
            margin: 0;
            padding: 10px;
            background: white;
        }
        .header { 
            text-align: center; 
            border-bottom: 2px dashed #000; 
            padding-bottom: 8px; 
            margin-bottom: 12px; 
        }
        .item-row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 3px; 
            padding: 1px 0;
        }
        .total-row { 
            border-top: 2px dashed #000; 
            padding-top: 8px; 
            margin-top: 8px; 
            font-weight: bold; 
        }
        .footer { 
            text-align: center; 
            margin-top: 15px; 
            font-size: 9px; 
            color: #666;
            border-top: 1px dashed #ccc;
            padding-top: 8px;
        }
        .section-title {
            font-weight: bold;
            margin: 8px 0 3px 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 2px;
            font-size: 10px;
        }
    </style>
    <script>
        window.onload = function() {
            window.print();
            setTimeout(function() {
                window.close();
            }, 1000);
        }
    </script>
</head>
<body>
    <div class="header">
        <h3 style="margin: 4px 0; font-size: 14px;">HILLSIDE LAUNDRY SHOP</h3>
        <p style="margin: 2px 0; font-size: 10px;">Professional Laundry Services</p>
        <div style="border-top: 1px dashed #ccc; margin: 6px 0;"></div>
        <small><strong>Order #:</strong> {{ $order->order_number }}</small><br>
        <small><strong>Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</small>
    </div>

    @if($order->customer)
    <div style="margin-bottom: 10px;">
        <div class="section-title">CUSTOMER INFORMATION</div>
        <strong>Name:</strong> {{ $order->customer->first_name }} {{ $order->customer->last_name }}<br>
        <strong>Type:</strong> {{ ucfirst($order->customer->customer_type) }}
    </div>
    @endif

    <div style="margin-bottom: 10px;">
        <div class="section-title">SERVICE DETAILS</div>
        <strong>Service:</strong> {{ $order->service->service_type }}<br>
        <strong>Mode:</strong> {{ ucfirst(str_replace('_', ' ', $order->service_mode)) }}<br>
        <strong>Loads:</strong> {{ $order->number_of_loads }}
    </div>

    <div style="margin-bottom: 10px;">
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
    </div>

    <!-- Totals -->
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

    <div class="footer">
        <p style="margin: 3px 0;">Thank you for choosing Hillside Laundry!</p>
        <p style="margin: 3px 0;">Please present this receipt when claiming</p>
        <p style="margin: 3px 0;"><strong>Status:</strong> {{ strtoupper($order->status) }}</p>
    </div>
</body>
</html>