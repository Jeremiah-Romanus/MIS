<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $query = Medicine::query()->latest();

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%")
                    ->orWhere('batch_number', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            match ($request->string('status')->toString()) {
                'low' => $query->lowStock(),
                'expired' => $query->expired(),
                'near-expiry' => $query->nearExpiry(),
                default => $query->where('status', $request->string('status')->toString()),
            };
        }

        return view('dashboard.medicines.index', [
            'medicines' => $query->paginate(10)->withQueryString(),
            'categories' => Medicine::query()->select('category')->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureCanManageMedicines($request);

        Medicine::create($this->validated($request) + [
            'created_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Medicine recorded successfully.');
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $this->ensureCanManageMedicines($request);

        $medicine->update($this->validated($request));

        return back()->with('success', 'Medicine details updated successfully.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $this->ensureCanManageMedicines(request());

        $medicine->update(['status' => 'inactive']);

        return back()->with('success', 'Medicine archived successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'generic_name' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'dosage_form' => ['required', 'string', 'max:80'],
            'strength' => ['nullable', 'string', 'max:80'],
            'unit' => ['required', 'string', 'max:50'],
            'batch_number' => ['nullable', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
            'supplier' => ['nullable', 'string', 'max:150'],
            'storage_location' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }

    private function ensureCanManageMedicines(Request $request): void
    {
        if (! in_array((string) ($request->user()?->role ?? ''), ['admin', 'hgadmin', 'procurement'], true)) {
            abort(403, 'Only the Procurement Officer can manage medicine records.');
        }
    }
}
