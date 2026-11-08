
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Stock Inventory Report</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #202124;
        }

        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #1a73e8;
            padding-bottom: 12px;
        }

        h1 {
            font-size: 20px;
            margin: 0 0 5px;
        }

        .subtitle {
            color: #5f6368;
            font-size: 10px;
        }

        .summary {
            margin: 15px 0;
            padding: 10px;
            background: #f1f3f4;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1f3f4;
            color: #202124;
            font-weight: bold;
            text-align: left;
        }

        th, td {
            border: 1px solid #dadce0;
            padding: 8px 7px;
        }

        tr:nth-child(even) {
            background: #fafafa;
        }

        .critical {
            color: #d93025;
            font-weight: bold;
        }

        .normal {
            color: #188038;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            color: #80868b;
            font-size: 8px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Stock Inventory Report</h1>
        <div class="subtitle">
            POS2 Inventory Management
        </div>
    </div>

    <div class="summary">
        <strong>Generated:</strong> {{ now()->format('F d, Y h:i A') }}
        &nbsp;&nbsp; | &nbsp;&nbsp;
        <strong>Total Products:</strong> {{ $products->count() }}
        &nbsp;&nbsp; | &nbsp;&nbsp;
        <strong>Critical Stock Level:</strong> {{ $criticalLevel }} units
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Description</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Unit</th>
                <th>Minimum Stock</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                @php
                    $isCritical = $product->stock_quantity < $criticalLevel;
                @endphp

                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description ?: 'No description' }}</td>
                    <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                    <td>{{ $product->stock_quantity }}</td>
                    <td>{{ $product->unit }}</td>
                    <td>{{ $criticalLevel }}</td>
                    <td class="{{ $isCritical ? 'critical' : 'normal' }}">
                        {{ $isCritical ? 'Critical' : 'In Stock' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">
                        No inventory records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        POS2 | Stock Inventory Report
    </div>

</body>
</html>
