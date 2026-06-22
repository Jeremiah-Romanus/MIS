@php($item = $medicine)
<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form method="POST" action="{{ $action }}" class="modal-content">
            @csrf
            @if($method !== 'POST')
                @method($method)
            @endif
            <div class="modal-header">
                <h5 class="modal-title">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="inventory-modal-grid">
                    <div>
                        <label class="form-label">Medicine name</label>
                        <input name="name" class="form-control" value="{{ old('name', $item?->name) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Generic name</label>
                        <input name="generic_name" class="form-control" value="{{ old('generic_name', $item?->generic_name) }}">
                    </div>
                    <div>
                        <label class="form-label">Category</label>
                        <input name="category" class="form-control" value="{{ old('category', $item?->category) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Dosage form</label>
                        <input name="dosage_form" class="form-control" value="{{ old('dosage_form', $item?->dosage_form) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Strength</label>
                        <input name="strength" class="form-control" value="{{ old('strength', $item?->strength) }}">
                    </div>
                    <div>
                        <label class="form-label">Unit</label>
                        <input name="unit" class="form-control" value="{{ old('unit', $item?->unit ?? 'packs') }}" required>
                    </div>
                    <div>
                        <label class="form-label">Batch number</label>
                        <input name="batch_number" class="form-control" value="{{ old('batch_number', $item?->batch_number) }}">
                    </div>
                    <div>
                        <label class="form-label">Expiry date</label>
                        <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $item?->expiry_date?->toDateString()) }}">
                    </div>
                    <div>
                        <label class="form-label">Quantity</label>
                        <input type="number" min="0" name="quantity" class="form-control" value="{{ old('quantity', $item?->quantity ?? 0) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Reorder level</label>
                        <input type="number" min="0" name="reorder_level" class="form-control" value="{{ old('reorder_level', $item?->reorder_level ?? 10) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Supplier</label>
                        <input name="supplier" class="form-control" value="{{ old('supplier', $item?->supplier) }}">
                    </div>
                    <div>
                        <label class="form-label">Storage location</label>
                        <input name="storage_location" class="form-control" value="{{ old('storage_location', $item?->storage_location) }}">
                    </div>
                    <div class="span-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" @selected(old('status', $item?->status ?? 'active') === 'active')>Active</option>
                            <option value="inactive" @selected(old('status', $item?->status) === 'inactive')>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Cancel
                </button>
                <button type="submit" class="btn btn-primary" data-loading-text="Saving...">
                    <i class="bi bi-check2-circle me-1"></i> Save
                </button>
            </div>
        </form>
    </div>
</div>
