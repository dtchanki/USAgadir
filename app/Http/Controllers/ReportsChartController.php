<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsChartController extends Controller
{
    public function attendance(Request $request)
    {
        $range = $request->get('range', '30d');

        if ($range === '7d') {
            $start = now()->subDays(6)->startOfDay();

            $rows = Attendance::query()
                ->selectRaw('DATE(date) as day, COUNT(*) as total')
                ->whereDate('date', '>=', $start)
                ->groupBy(DB::raw('DATE(date)'))
                ->orderBy('day')
                ->get();

            $period = collect(range(0, 6))->map(fn ($i) => now()->subDays(6 - $i)->format('Y-m-d'));
        } elseif ($range === '12m') {
            $start = now()->subMonths(11)->startOfMonth();

            $rows = Attendance::query()
                ->selectRaw("DATE_FORMAT(date, '%Y-%m') as month, COUNT(*) as total")
                ->whereDate('date', '>=', $start)
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            $period = collect(range(0, 11))->map(fn ($i) => now()->subMonths(11 - $i)->format('Y-m'));
        } else {
            $start = now()->subDays(29)->startOfDay();

            $rows = Attendance::query()
                ->selectRaw('DATE(date) as day, COUNT(*) as total')
                ->whereDate('date', '>=', $start)
                ->groupBy(DB::raw('DATE(date)'))
                ->orderBy('day')
                ->get();

            $period = collect(range(0, 29))->map(fn ($i) => now()->subDays(29 - $i)->format('Y-m-d'));
        }

        $map = $rows->pluck('total', isset($rows[0]) && property_exists($rows[0], 'month') ? 'month' : 'day');

        $labels = [];
        $values = [];

        foreach ($period as $key) {
            if ($range === '12m') {
                $labels[] = Carbon::createFromFormat('Y-m', $key)->format('M Y');
            } else {
                $labels[] = Carbon::parse($key)->format('d M');
            }

            $values[] = (int) ($map[$key] ?? 0);
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values,
        ]);
    }
}
