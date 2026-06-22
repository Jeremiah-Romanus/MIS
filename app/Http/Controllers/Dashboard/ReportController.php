<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\Medicine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $month = $request->string('month')->toString();

        if ($month !== '') {
            $monthDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $from = $monthDate->toDateString();
            $to = $monthDate->copy()->endOfMonth()->toDateString();
        } else {
            $from = $request->date('from')?->toDateString() ?? now()->startOfMonth()->toDateString();
            $to = $request->date('to')?->toDateString() ?? now()->toDateString();
            $month = '';
        }

        $usage = Distribution::query()
            ->selectRaw('medicine_id, SUM(quantity) as total_quantity')
            ->with('medicine')
            ->whereBetween('distributed_on', [$from, $to])
            ->groupBy('medicine_id')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        return view('dashboard.reports.index', [
            'from' => $from,
            'to' => $to,
            'month' => $month,
            'usage' => $usage,
            'lowStock' => Medicine::query()->lowStock()->orderBy('quantity')->get(),
            'expired' => Medicine::query()->expired()->orderBy('expiry_date')->get(),
            'nearExpiry' => Medicine::query()->nearExpiry()->orderBy('expiry_date')->get(),
            'totalStockValue' => Medicine::sum('quantity'),
            'distributedCount' => Distribution::query()->whereBetween('distributed_on', [$from, $to])->sum('quantity'),
        ]);
    }
}
