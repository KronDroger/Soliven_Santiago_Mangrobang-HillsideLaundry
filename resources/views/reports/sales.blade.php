<!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Sales Report - Hillside Laundry</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            margin: 15px;
            line-height: 1.2;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #333;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
        }
        .header p {
            margin: 3px 0;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 9px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 4px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 9px;
        }
        .summary {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 15px;
            font-size: 10px;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
        }
        .status-pending { background-color: #fff3cd; color: #856404; padding: 2px 6px; border-radius: 3px; }
        .status-in_progress { background-color: #d1edff; color: #004085; padding: 2px 6px; border-radius: 3px; }
        .status-completed { background-color: #d4edda; color: #155724; padding: 2px 6px; border-radius: 3px; }
        .status-claimed { background-color: #28a745; color: white; padding: 2px 6px; border-radius: 3px; }
        .status-cancelled { background-color: #f8d7da; color: #721c24; padding: 2px 6px; border-radius: 3px; }
        .item-details {
            font-size: 8px;
            line-height: 1.1;
        }
        .nowrap {
            white-space: nowrap;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .page-break { page-break-before: always; }
        .printed-by {
            background-color: #e9ecef;
            padding: 5px 10px;
            border-radius: 3px;
            margin-bottom: 10px;
            font-size: 9px;
            border-left: 3px solid #4e73df;
        }
    </style>
    </head>
    <body>
    <div class="header">
        <h2>Hillside Laundry - Sales Report</h2>
        <p>Generated: {{ now()->format('Y-m-d H:i') }}</p>
        @if(isset($orders) && $orders->count() > 0)
            <p>Period: {{ $orders->first()->created_at->format('Y-m-d') }} to {{ $orders->last()->created_at->format('Y-m-d') }}</p>
        @endif
    </div>

    <!-- Printed By Information -->
    <div class="printed-by">
        <strong>Printed By:</strong> 
        {{ auth()->user()->email }} 
        ({{ auth()->user()->role === 'admin' ? 'Administrator' : 'Staff' }}) 
        | {{ auth()->user()->email }}
    </div>

    <div class="summary">
        <strong>Report Summary:</strong><br>
        Total Orders: {{ $totalOrders ?? 0 }} | 
        Total Sales: ₱{{ number_format($totalSales ?? 0, 2) }}
    </div>

    <table>
        <thead>
        <tr>
            <th width="10%">Date & Time</th>
            <th width="8%">Order #</th>
            <th width="10%">Customer</th>
            <th width="8%">Service</th>
            <th width="8%">Service Type</th>
            <th width="15%">Item Details</th>
            <th width="5%" class="text-center">Loads</th>
            <th width="8%" class="text-right">Subtotal</th>
            <th width="8%" class="text-right">Tax</th>
            <th width="10%" class="text-right">Total</th>
            <th width="8%">Status</th>
        </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
            <td class="nowrap">{{ $order->created_at->format('m/d/y H:i') }}</td>
            <td><strong>{{ $order->order_number }}</strong></td>
            <td>{{ $order->customer ? $order->customer->first_name . ' ' . $order->customer->last_name : 'Walk-in' }}</td>
            <td>{{ $order->service ? $order->service->service_type : 'N/A' }}</td>
            <td>{{ $order->service_mode ? ucfirst(str_replace('_', ' ', $order->service_mode)) : 'N/A' }}</td>
            <td class="item-details">
                @php
                    $allItems = [];
                    
                    // Get items from order_details (tracking items)
                    if ($order->orderDetails && $order->orderDetails->count() > 0) {
                        foreach($order->orderDetails as $detail) {
                            $itemText = ucfirst(str_replace('_', ' ', $detail->item_type)) . ': ' . $detail->quantity . ' pcs';
                            if ($detail->notes) {
                                $itemText .= ' (' . \Illuminate\Support\Str::limit($detail->notes, 20) . ')';
                            }
                            $allItems[] = $itemText;
                        }
                    }
                    
                    // Get items from pos_order_items (paid items)
                    if ($order->items && $order->items->count() > 0) {
                        foreach($order->items as $item) {
                            $allItems[] = $item->item_name . ': ' . $item->quantity . ' pcs';
                        }
                    }
                    
                    // Get addons
                    if ($order->addons && $order->addons->count() > 0) {
                        foreach($order->addons as $addon) {
                            if ($addon->addon) {
                                $allItems[] = $addon->addon->name . ': ' . $addon->quantity . ' pcs';
                            }
                        }
                    }
                @endphp
                
                @if(count($allItems) > 0)
                    @foreach($allItems as $item)
                        • {{ $item }}@if(!$loop->last)<br>@endif
                    @endforeach
                @else
                    -
                @endif
            </td>
            <td class="text-center">{{ $order->number_of_loads }}</td>
            <td class="text-right">₱{{ number_format($order->subtotal, 2) }}</td>
            <td class="text-right">₱{{ number_format($order->tax, 2) }}</td>
            <td class="text-right"><strong>₱{{ number_format($order->total, 2) }}</strong></td>
            <td class="text-center">
                <span class="status-{{ $order->status }}">
                    {{ strtoupper($order->status) }}
                </span>
            </td>
            </tr>
        @empty
            <tr>
            <td colspan="11" style="text-align: center;">No orders found for the selected period</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    @if($orders->count() > 0)
        <div class="page-break"></div>
        
        <h3 style="font-size: 12px; margin-bottom: 10px;">Detailed Item Summary</h3>
        <table>
            <thead>
                <tr>
                    <th width="40%">Item Type</th>
                    <th width="30%" class="text-center">Total Quantity</th>
                    <th width="30%" class="text-center">Number of Orders</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $itemSummary = [];
                    foreach($orders as $order) {
                        // Process order_details items
                        if ($order->orderDetails) {
                            foreach($order->orderDetails as $detail) {
                                $itemType = $detail->item_type ? ucfirst(str_replace('_', ' ', $detail->item_type)) : 'Unknown Item';
                                if (!isset($itemSummary[$itemType])) {
                                    $itemSummary[$itemType] = [
                                        'total_quantity' => 0,
                                        'order_count' => 0,
                                        'orders' => []
                                    ];
                                }
                                $itemSummary[$itemType]['total_quantity'] += $detail->quantity;
                                if (!in_array($order->id, $itemSummary[$itemType]['orders'])) {
                                    $itemSummary[$itemType]['orders'][] = $order->id;
                                    $itemSummary[$itemType]['order_count']++;
                                }
                            }
                        }
                        
                        // Process pos_order_items
                        if ($order->items) {
                            foreach($order->items as $item) {
                                $itemName = $item->item_name;
                                if (!isset($itemSummary[$itemName])) {
                                    $itemSummary[$itemName] = [
                                        'total_quantity' => 0,
                                        'order_count' => 0,
                                        'orders' => []
                                    ];
                                }
                                $itemSummary[$itemName]['total_quantity'] += $item->quantity;
                                if (!in_array($order->id, $itemSummary[$itemName]['orders'])) {
                                    $itemSummary[$itemName]['orders'][] = $order->id;
                                    $itemSummary[$itemName]['order_count']++;
                                }
                            }
                        }
                        
                        // Process addons
                        if ($order->addons) {
                            foreach($order->addons as $addon) {
                                if ($addon->addon) {
                                    $addonName = $addon->addon->name . ' (Addon)';
                                    if (!isset($itemSummary[$addonName])) {
                                        $itemSummary[$addonName] = [
                                            'total_quantity' => 0,
                                            'order_count' => 0,
                                            'orders' => []
                                        ];
                                    }
                                    $itemSummary[$addonName]['total_quantity'] += $addon->quantity;
                                    if (!in_array($order->id, $itemSummary[$addonName]['orders'])) {
                                        $itemSummary[$addonName]['orders'][] = $order->id;
                                        $itemSummary[$addonName]['order_count']++;
                                    }
                                }
                            }
                        }
                    }
                @endphp
                
                @foreach($itemSummary as $itemType => $data)
                <tr>
                    <td>{{ $itemType }}</td>
                    <td class="text-center">{{ $data['total_quantity'] }} pcs</td>
                    <td class="text-center">{{ $data['order_count'] }}</td>
                </tr>
                @endforeach
                
                <tr style="border-top: 2px solid #333;">
                    <td><strong>Total</strong></td>
                    <td class="text-center"><strong>{{ array_sum(array_column($itemSummary, 'total_quantity')) }} pcs</strong></td>
                    <td class="text-center"><strong>{{ $totalOrders }}</strong></td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 15px;">
            <h3 style="font-size: 12px; margin-bottom: 10px;">Order Status Summary</h3>
            <table>
                <thead>
                    <tr>
                        <th width="50%">Status</th>
                        <th width="25%" class="text-center">Count</th>
                        <th width="25%" class="text-center">Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $statusCounts = $orders->groupBy('status')->map->count();
                        $totalOrdersCount = $orders->count();
                    @endphp
                    
                    @foreach($statusCounts as $status => $count)
                    <tr>
                        <td>
                            <span class="status-{{ $status }}">
                                {{ strtoupper($status) }}
                            </span>
                        </td>
                        <td class="text-center">{{ $count }}</td>
                        <td class="text-center">{{ number_format(($count / $totalOrdersCount) * 100, 1) }}%</td>
                    </tr>
                    @endforeach
                    
                    <tr style="border-top: 2px solid #333;">
                        <td><strong>Total</strong></td>
                        <td class="text-center"><strong>{{ $totalOrdersCount }}</strong></td>
                        <td class="text-center"><strong>100%</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

    <div class="footer">
        Hillside Laundry Shop Sales Report | Generated automatically by the system
    </div>
    </body>
    </html>