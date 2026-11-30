
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $periodTitle }}</title>

    <style>
        @page {
            margin: 35px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #202124;
            font-size: 11px;
        }

        .header {
            border-bottom: 2px solid #1a73e8;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #1a73e8;
        }

        .muted {
            color: #80868b;
            font-size: 10px;
        }

        .summary {
            width: 100%;
            margin-bottom: 25px;
        }

        .summary td {
            width: 50%;
            padding: 15px;
            background: #f8fafd;
            border: 1px solid #e8eaed;
        }

        .summary-value {
            font-size: 20px;
            font-weight: bold;
            margin-top: 8px;
        }

        h3 {
            font-size: 13px;
            margin-bottom: 12px;
        }

        .chart {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }

        .chart td {
            padding: 6px 4px;
            vertical-align: middle;
        }

        .bar-bg {
            background: #e8f0fe;
            height: 12px;
            width: 100%;
        }

        .bar {
            background: #4285f4;
            height: 12px;
        }

        table.breakdown {
            width: 100%;
            border-collapse: collapse;
        }

        .breakdown th {
            background: #f1f3f4;
            color: #5f6368;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            padding: 10px;
        }

        .breakdown td {
            border-bottom: 1px solid #e8eaed;
            padding: 10px;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .total {
            font-weight: bold;
            background: #f8fafd;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #e8eaed;
            padding-top: 10px;
            font-size: 9px;
            color: #80868b;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="brand">POS2</div>
        <div style="font-size: 15px; font-weight: bold; margin-top: 8px;">
            {{ $periodTitle }}
        </div>
        <p class="muted">
            {{ $startDate->format('F d, Y') }} — {{ $endDate->format('F d, Y') }}
        </p>
        <p class="muted">
            Generated: {{ $generatedAt->format('F d, Y h:i A') }}
        </p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="muted">TOTAL SALES</div>
                <div class="summary-value">
                    ₱{{ number_format($totalSales, 2) }}
                </div>
            </td>
            <td>
                <div class="muted">TOTAL TRANSACTIONS</div>
                <div class="summary-value">
                    {{ number_format($totalTransactions) }}
                </div>
            </td>
        </tr>
    </table>

    <h3>Sales Graph</h3>

    <table width="100%" style="border-collapse: collapse; margin-bottom: 25px;">
        <tr>
            @foreach ($salesData as $item)
                <td width="{{ 100 / count($salesData) }}%"
                    valign="bottom"
                    align="center"
                    style="padding: 3px 2px;">

                    <div style="font-size: 7px; color: #5f6368; margin-bottom: 5px;">
                        {{ $item['total'] > 0 ? number_format($item['total'], 0) : '' }}
                    </div>

                    <div style="
                        height: {{ $item['total'] > 0 ? max(3, ($item['total'] / max(collect($salesData)->max('total'), 1)) * 130) : 0 }}px;
                        width: 70%;
                        margin: 0 auto;
                        background-color: #4285f4;
                    "></div>

                    <div style="font-size: 7px; color: #5f6368; margin-top: 5px;">
                        {{ $period === 'year' ? substr($item['label'], 0, 3) : ($period === 'week' ? \Carbon\Carbon::parse($item['label'])->format('D') : \Carbon\Carbon::parse($item['label'])->format('d')) }}
                    </div>

                </td>
            @endforeach
        </tr>
    </table>


    <h3>Detailed Sales Breakdown</h3>

    <table class="breakdown">
        <thead>
            <tr>
                <th>Period</th>
                <th class="center">Transactions</th>
                <th class="right">Total Sales</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($salesData as $item)
                <tr>
                    <td>{{ $item['label'] }}</td>
                    <td class="center">{{ number_format($item['transactions']) }}</td>
                    <td class="right">₱{{ number_format($item['total'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr class="total">
                <td>Grand Total</td>
                <td class="center">{{ number_format($totalTransactions) }}</td>
                <td class="right">₱{{ number_format($totalSales, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        POS2 Point of Sale Management System · Official Sales Summary
    </div>

</body>
</html>
