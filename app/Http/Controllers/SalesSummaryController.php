<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesSummaryController extends Controller
{
    public function index(Request $request)
    {
        $report = $this->buildReport($request);

        return view('pages.sales-summary.index', $report);
    }

    public function pdf(Request $request)
    {
        $report = $this->buildReport($request);

        $pdf = Pdf::loadView('pages.sales-summary.pdf', $report)
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'POS2-Sales-Summary-' . $report['period'] . '-' . $report['reference'] . '.pdf'
        );
    }

    private function buildReport(Request $request): array
    {
        $period = $request->input('period', 'week');

        if (!in_array($period, ['week', 'month', 'year'])) {
            $period = 'week';
        }

        $reference = '';
        $startDate = null;
        $endDate = null;
        $labels = [];
        $salesData = [];

        if ($period === 'week') {
            $selectedDate = Carbon::parse(
                $request->input('date', now()->toDateString())
            );

            $startDate = $selectedDate->copy()->startOfWeek(Carbon::MONDAY);
            $endDate = $selectedDate->copy()->endOfWeek(Carbon::SUNDAY);

            $reference = $startDate->format('Y-m-d');

            $sales = Sale::where('status', 'completed')
                ->whereBetween('created_at', [
                    $startDate->copy()->startOfDay(),
                    $endDate->copy()->endOfDay(),
                ])
                ->selectRaw('DATE(created_at) as bucket, SUM(total_amount) as total, COUNT(*) as transactions')
                ->groupBy('bucket')
                ->get()
                ->keyBy('bucket');

            $cursor = $startDate->copy();

            while ($cursor->lte($endDate)) {
                $key = $cursor->toDateString();
                $record = $sales->get($key);

                $labels[] = $cursor->format('D, M d');

                $salesData[] = [
                    'label' => $cursor->format('l, F d, Y'),
                    'total' => (float) ($record->total ?? 0),
                    'transactions' => (int) ($record->transactions ?? 0),
                ];

                $cursor->addDay();
            }
        }

        elseif ($period === 'month') {
            $selectedMonth = $request->input('month', now()->format('Y-m'));

            if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $selectedMonth)) {
                $selectedMonth = now()->format('Y-m');
            }

            $startDate = Carbon::createFromFormat('!Y-m', $selectedMonth)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();

            $reference = $selectedMonth;

            $sales = Sale::where('status', 'completed')
                ->whereBetween('created_at', [
                    $startDate->copy()->startOfDay(),
                    $endDate->copy()->endOfDay(),
                ])
                ->selectRaw('DATE(created_at) as bucket, SUM(total_amount) as total, COUNT(*) as transactions')
                ->groupBy('bucket')
                ->get()
                ->keyBy('bucket');

            $cursor = $startDate->copy();

            while ($cursor->lte($endDate)) {
                $key = $cursor->toDateString();
                $record = $sales->get($key);

                $labels[] = $cursor->format('d');

                $salesData[] = [
                    'label' => $cursor->format('F d, Y'),
                    'total' => (float) ($record->total ?? 0),
                    'transactions' => (int) ($record->transactions ?? 0),
                ];

                $cursor->addDay();
            }
        }

        else {
            $selectedYear = $request->input('year', now()->year);

            if (!preg_match('/^\d{4}$/', (string) $selectedYear)
                || (int) $selectedYear < 2000
                || (int) $selectedYear > 2100) {
                $selectedYear = now()->year;
            }

            $selectedYear = (int) $selectedYear;

            $startDate = Carbon::create($selectedYear, 1, 1)->startOfYear();
            $endDate = $startDate->copy()->endOfYear();

            $reference = (string) $selectedYear;

            $sales = Sale::where('status', 'completed')
                ->whereYear('created_at', $selectedYear)
                ->selectRaw('MONTH(created_at) as bucket, SUM(total_amount) as total, COUNT(*) as transactions')
                ->groupBy('bucket')
                ->get()
                ->keyBy('bucket');

            for ($month = 1; $month <= 12; $month++) {
                $record = $sales->get($month);

                $labels[] = Carbon::create($selectedYear, $month, 1)->format('M');

                $salesData[] = [
                    'label' => Carbon::create($selectedYear, $month, 1)->format('F Y'),
                    'total' => (float) ($record->total ?? 0),
                    'transactions' => (int) ($record->transactions ?? 0),
                ];
            }
        }

        $totalSales = collect($salesData)->sum('total');
        $totalTransactions = collect($salesData)->sum('transactions');

        $maximum = max(collect($salesData)->max('total') ?? 0, 1);

        foreach ($salesData as $index => $item) {
            $salesData[$index]['percentage'] = $item['total'] > 0
                ? ($item['total'] / $maximum) * 100
                : 0;
        }

        return [
            'period' => $period,
            'reference' => $reference,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'labels' => $labels,
            'salesData' => $salesData,
            'totalSales' => $totalSales,
            'totalTransactions' => $totalTransactions,
            'generatedAt' => now(),
            'selectedDate' => $request->input('date', now()->toDateString()),
            'selectedMonth' => $request->input('month', now()->format('Y-m')),
            'selectedYear' => $request->input('year', now()->year),
            'periodTitle' => [
                'week' => 'Weekly Sales Summary',
                'month' => 'Monthly Sales Summary',
                'year' => 'Yearly Sales Summary',
            ][$period],
        ];
    }
}
