<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function overview()
    {
        $now = CarbonImmutable::now();
        $monthStart = $now->startOfMonth();

        $shipmentsThisMonth = DB::table('shipments')
            ->where('scheduled_pickup_at', '>=', $monthStart)
            ->count();

        $revenueYtdCents = (int) DB::table('invoices')
            ->whereYear('issued_on', $now->year)
            ->whereIn('status', ['sent', 'paid', 'overdue'])
            ->sum('total_cents');

        $onTimePct = $this->computeOnTimePct($now->subMonths(3), $now);

        return response()->json([
            'shipments_this_month' => $shipmentsThisMonth,
            'revenue_ytd_cents' => $revenueYtdCents,
            'on_time_last_90_days_pct' => $onTimePct,
        ]);
    }

    public function revenue(Request $request)
    {
        $months = max(1, min(24, (int) $request->query('months', 12)));
        $end = CarbonImmutable::now()->startOfMonth()->addMonth();
        $start = $end->subMonths($months);

        $rows = DB::table('invoices')
            ->selectRaw("DATE_FORMAT(issued_on, '%Y-%m-01') as month")
            ->selectRaw('SUM(total_cents) as billed_total_cents')
            ->selectRaw("SUM(CASE WHEN status = 'paid' THEN total_cents ELSE 0 END) as paid_total_cents")
            ->whereBetween('issued_on', [$start->toDateString(), $end->toDateString()])
            ->whereIn('status', ['sent', 'paid', 'overdue'])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'from' => $start->toDateString(),
            'to' => $end->toDateString(),
            'series' => $rows,
        ]);
    }

    public function onTimePerformance(Request $request)
    {
        $days = max(7, min(365, (int) $request->query('days', 90)));
        $end = CarbonImmutable::now();
        $start = $end->subDays($days);

        $pct = $this->computeOnTimePct($start, $end);

        $byCustomer = DB::table('shipments')
            ->join('customers', 'customers.id', '=', 'shipments.customer_id')
            ->selectRaw('customers.id as customer_id, customers.name as customer_name')
            ->selectRaw('COUNT(*) as delivered_count')
            ->selectRaw("SUM(CASE WHEN delivered_at <= scheduled_dropoff_at THEN 1 ELSE 0 END) as on_time_count")
            ->where('shipments.status', '=', 'delivered')
            ->whereNotNull('shipments.delivered_at')
            ->whereNotNull('shipments.scheduled_dropoff_at')
            ->whereBetween('shipments.delivered_at', [$start, $end])
            ->groupBy('customers.id', 'customers.name')
            ->havingRaw('COUNT(*) >= 3')
            ->orderByRaw('(on_time_count / delivered_count) ASC')
            ->limit(10)
            ->get()
            ->map(function ($row) {
                $delivered = (int) $row->delivered_count;
                $onTime = (int) $row->on_time_count;
                return [
                    'customer_id' => (int) $row->customer_id,
                    'customer_name' => $row->customer_name,
                    'delivered_count' => $delivered,
                    'on_time_count' => $onTime,
                    'on_time_pct' => $delivered > 0 ? round(($onTime / $delivered) * 100, 1) : null,
                ];
            });

        return response()->json([
            'from' => $start->toDateTimeString(),
            'to' => $end->toDateTimeString(),
            'on_time_pct' => $pct,
            'worst_10_customers' => $byCustomer,
        ]);
    }

    private function computeOnTimePct(CarbonImmutable $start, CarbonImmutable $end): float
    {
        $delivered = (int) DB::table('shipments')
            ->where('status', '=', 'delivered')
            ->whereNotNull('delivered_at')
            ->whereNotNull('scheduled_dropoff_at')
            ->whereBetween('delivered_at', [$start, $end])
            ->count();

        if ($delivered === 0) {
            return 0.0;
        }

        $onTime = (int) DB::table('shipments')
            ->where('status', '=', 'delivered')
            ->whereNotNull('delivered_at')
            ->whereNotNull('scheduled_dropoff_at')
            ->whereBetween('delivered_at', [$start, $end])
            ->whereColumn('delivered_at', '<=', 'scheduled_dropoff_at')
            ->count();

        return round(($onTime / $delivered) * 100, 1);
    }
}

