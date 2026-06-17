<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventory Usage Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #4e73df;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #4e73df;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary {
            background: #f8f9fc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-around;
        }
        .summary-item {
            text-align: center;
        }
        .summary-item .label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .summary-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #4e73df;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        thead {
            background: #4e73df;
            color: white;
        }
        th {
            padding: 10px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e3e6f0;
        }
        tr:nth-child(even) {
            background: #f8f9fc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            padding-top: 15px;
            border-top: 1px solid #e3e6f0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Hillside Laundry Shop</h1>
        <h2 style="margin: 10px 0; color: #1cc88a;">Inventory Usage Report</h2>
        <p>Period: {{ \Carbon\Carbon::parse($fromDate)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($toDate)->format('M d, Y') }}</p>
        <p>Generated: {{ now()->format('F d, Y g:i A') }}</p>
    </div>

    <div class="summary" style="display: table; width: 100%;">
        <div class="summary-item" style="display: table-cell; width: 33%; text-align: center;">
            <div class="label">Total Units Used</div>
            <div class="value">{{ number_format($totalQuantity) }}</div>
        </div>
        <div class="summary-item" style="display: table-cell; width: 33%; text-align: center;">
            <div class="label">Total Cost</div>
            <div class="value" style="color: #e74a3b;">PHP {{ number_format($totalCost, 2) }}</div>
        </div>
        <div class="summary-item" style="display: table-cell; width: 33%; text-align: center;">
            <div class="label">Total Value</div>
            <div class="value" style="color: #1cc88a;">PHP {{ number_format($totalValue, 2) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Brand</th>
                <th>Unit</th>
                <th class="text-center">Qty Used</th>
                <th class="text-right">Buy Price</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Total Cost</th>
                <th class="text-right">Total Value</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usageData as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="font-bold">{{ $item['product_name'] }}</td>
                <td>{{ $item['brand'] }}</td>
                <td>{{ $item['unit'] }}</td>
                <td class="text-center font-bold">{{ $item['total_quantity_used'] }}</td>
                <td class="text-right">PHP {{ number_format($item['buy_price'], 2) }}</td>
                <td class="text-right">PHP {{ number_format($item['unit_price'], 2) }}</td>
                <td class="text-right font-bold">PHP {{ number_format($item['total_cost'], 2) }}</td>
                <td class="text-right font-bold">PHP {{ number_format($item['total_value'], 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No inventory usage data for selected period</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Hillside Laundry Shop</strong> | Stu. Niño Hillside Subdivision, Davao City</p>
        <p>This is a computer-generated report. No signature required.</p>
    </div>
</body>
</html>
