<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DistributionController extends Controller
{
    public function index(Request $request): View
    {
        $distributions = Distribution::query()
            ->with(['medicine', 'distributor'])
            ->when($request->filled('from'), fn ($query) => $query->whereDate('distributed_on', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('distributed_on', '<=', $request->date('to')))
            ->latest('distributed_on')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.distributions.index', [
            'distributions' => $distributions,
            'medicines' => Medicine::query()->where('status', 'active')->where('quantity', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'recipient_unit' => ['required', 'string', 'max:120'],
            'distributed_on' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $medicine = Medicine::query()->lockForUpdate()->findOrFail($data['medicine_id']);

            if ($medicine->quantity < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock for this distribution.',
                ]);
            }

            $medicine->decrement('quantity', (int) $data['quantity']);

            Distribution::create($data + [
                'distributed_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', 'Distribution recorded and stock updated.');
    }
}
