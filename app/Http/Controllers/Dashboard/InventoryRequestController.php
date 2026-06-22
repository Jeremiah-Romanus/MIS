<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\InventoryRequest;
use App\Models\Medicine;
use App\Models\User;
use App\Notifications\InventoryRequestReviewed;
use App\Notifications\InventoryRequestSubmitted;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryRequestController extends Controller
{
    public function index(Request $request): View
    {
        $role = (string) ($request->user()?->role ?? '');

        $requests = InventoryRequest::query()
            ->with(['medicine', 'requester', 'reviewer'])
            ->when(! in_array($role, ['admin', 'hgadmin', 'procurement'], true), function ($query) use ($request) {
                $query->where('requested_by', $request->user()?->id);
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.requests.index', [
            'requests' => $requests,
            'medicines' => Medicine::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (($request->user()?->role ?? null) === 'procurement') {
            abort(403, 'Procurement users approve requests and cannot submit pharmacy requests.');
        }

        $data = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'quantity_requested' => ['required', 'integer', 'min:1'],
            'priority' => ['required', Rule::in(['normal', 'urgent', 'critical'])],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $inventoryRequest = InventoryRequest::create($data + [
            'requested_by' => $request->user()->id,
            'status' => 'pending',
        ]);

        User::query()
            ->whereIn('role', ['admin', 'hgadmin', 'procurement'])
            ->where('status', 'active')
            ->get()
            ->each(fn (User $user) => $user->notify(new InventoryRequestSubmitted($inventoryRequest)));

        return back()->with('success', 'Inventory request submitted successfully.');
    }

    public function review(Request $request, InventoryRequest $inventoryRequest): RedirectResponse
    {
        if ($inventoryRequest->status === 'fulfilled') {
            return back()->with('error', 'Fulfilled requests cannot be changed.');
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'quantity_approved' => ['nullable', 'required_if:status,approved', 'integer', 'min:1', 'max:'.$inventoryRequest->quantity_requested],
            'review_note' => ['nullable', 'required_if:status,rejected', 'string', 'max:1000'],
        ]);

        $inventoryRequest->update([
            'status' => $data['status'],
            'quantity_approved' => $data['status'] === 'approved' ? $data['quantity_approved'] : null,
            'review_note' => $data['review_note'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $inventoryRequest->refresh()->load(['medicine', 'requester', 'reviewer']);
        $inventoryRequest->requester?->notify(new InventoryRequestReviewed($inventoryRequest));

        return back()->with('success', 'Request decision saved and the pharmacist has been notified.');
    }

    public function fulfill(Request $request, InventoryRequest $inventoryRequest): RedirectResponse
    {
        if ($inventoryRequest->status !== 'approved') {
            return back()->with('error', 'Only approved requests can be distributed.');
        }

        $data = $request->validate([
            'recipient_unit' => ['required', 'string', 'max:120'],
            'distributed_on' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $inventoryRequest, $data) {
            $medicine = Medicine::query()->lockForUpdate()->findOrFail($inventoryRequest->medicine_id);
            $quantity = (int) $inventoryRequest->quantity_approved;

            if ($medicine->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity_approved' => 'Insufficient stock for this distribution.',
                ]);
            }

            $medicine->decrement('quantity', $quantity);

            $inventoryRequest->update(['status' => 'fulfilled']);

            $medicine->distributions()->create([
                'inventory_request_id' => $inventoryRequest->id,
                'distributed_by' => $request->user()->id,
                'quantity' => $quantity,
                'recipient_unit' => $data['recipient_unit'],
                'distributed_on' => $data['distributed_on'],
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return back()->with('success', 'Request fulfilled and stock updated.');
    }
}
