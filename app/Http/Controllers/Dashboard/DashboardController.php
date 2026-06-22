<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Distribution;
use App\Models\InventoryRequest;
use App\Models\Medicine;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $currentUser = auth()->user();
        $role = $currentUser?->role ?? 'pharmacist';
        $roleLabel = match ($role) {
            'procurement' => 'Procurement Officer',
            'pharmacist' => 'Pharmacist',
            default => str($role)->replace('_', ' ')->title()->toString(),
        };

        $pharmacistStats = [
            [
                'label' => 'Medicines',
                'value' => Medicine::count(),
                'icon' => 'bi-capsule',
                'tone' => 'blue',
            ],
            [
                'label' => 'Low Stock',
                'value' => Medicine::lowStock()->count(),
                'icon' => 'bi-exclamation-triangle',
                'tone' => 'slate',
            ],
            [
                'label' => 'Near Expiry',
                'value' => Medicine::nearExpiry()->count(),
                'icon' => 'bi-calendar2-x',
                'tone' => 'teal',
            ],
            [
                'label' => 'Units In Stock',
                'value' => Medicine::sum('quantity'),
                'icon' => 'bi-box-seam',
                'tone' => 'amber',
            ],
            [
                'label' => 'Expired Items',
                'value' => Medicine::expired()->count(),
                'icon' => 'bi-shield-exclamation',
                'tone' => 'blue',
            ],
        ];

        $procurementStats = [
            [
                'label' => 'Medicines',
                'value' => Medicine::count(),
                'icon' => 'bi-capsule',
                'tone' => 'blue',
            ],
            [
                'label' => 'Approve Requests',
                'value' => InventoryRequest::where('status', 'pending')->count(),
                'icon' => 'bi-inboxes',
                'tone' => 'amber',
            ],
            [
                'label' => 'Distribution',
                'value' => Distribution::whereBetween('distributed_on', [now()->startOfMonth(), now()])->sum('quantity'),
                'icon' => 'bi-truck',
                'tone' => 'teal',
            ],
            [
                'label' => 'Reports',
                'value' => 'Ready',
                'icon' => 'bi-bar-chart-fill',
                'tone' => 'slate',
            ],
        ];

        $stats = $role === 'pharmacist' ? $pharmacistStats : $procurementStats;
        $summaryTiles = [];
        $showOperationalPanels = $role !== 'pharmacist';
        $requestsLabel = $role === 'procurement' ? 'Approve Requests' : 'View Requests';
        $pharmacistWelcome = [
            'title' => 'Welcome to the Pharmacist dashboard',
            'message' => 'You are logged in as the Pharmacist. Use this workspace to monitor medicine stock, submit store requests through the Procurement Officer, and generate medicine usage reports.',
            'unit' => 'Pharmacy medicine management',
        ];

        $monthlyUsage = Distribution::query()
            ->selectRaw('MONTH(distributed_on) as month_number, SUM(quantity) as total')
            ->whereYear('distributed_on', now()->year)
            ->groupBy('month_number')
            ->pluck('total', 'month_number');

        $usageSeries = collect(range(1, 12))->map(fn ($month) => (int) ($monthlyUsage[$month] ?? 0))->values();
        $recentRequests = InventoryRequest::with(['medicine', 'requester'])->latest()->limit(5)->get();
        $dashboardMedicines = Medicine::query()
            ->orderBy('name')
            ->get();
        $requestableMedicines = Medicine::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        $pharmacistRequests = InventoryRequest::with('medicine')
            ->where('requested_by', $currentUser?->id)
            ->latest()
            ->limit(6)
            ->get();
        $reportFrom = now()->startOfMonth()->toDateString();
        $reportTo = now()->toDateString();
        $reportMonth = now()->format('Y-m');
        $alerts = Medicine::query()
            ->where(fn ($query) => $query->lowStock()->orWhere(fn ($inner) => $inner->nearExpiry()))
            ->orderBy('expiry_date')
            ->limit(6)
            ->get();
        $medicineNotifications = [
            [
                'label' => 'Expired Medicines',
                'count' => Medicine::expired()->count(),
                'icon' => 'bi-shield-exclamation',
                'tone' => 'danger',
                'items' => Medicine::expired()->orderBy('expiry_date')->limit(4)->get(),
            ],
            [
                'label' => 'Near Expiry',
                'count' => Medicine::nearExpiry()->count(),
                'icon' => 'bi-calendar2-x',
                'tone' => 'warning',
                'items' => Medicine::nearExpiry()->orderBy('expiry_date')->limit(4)->get(),
            ],
            [
                'label' => 'Active Medicines',
                'count' => Medicine::where('status', 'active')->count(),
                'icon' => 'bi-check2-circle',
                'tone' => 'success',
                'items' => Medicine::where('status', 'active')->latest()->limit(4)->get(),
            ],
        ];

        return view('dashboard.dashboard', compact(
            'stats',
            'summaryTiles',
            'usageSeries',
            'recentRequests',
            'alerts',
            'medicineNotifications',
            'showOperationalPanels',
            'requestsLabel',
            'currentUser',
            'roleLabel',
            'dashboardMedicines',
            'requestableMedicines',
            'pharmacistRequests',
            'reportFrom',
            'reportTo',
            'reportMonth',
            'pharmacistWelcome'
        ));
    }
}
