<?php

namespace App\Notifications;

use App\Models\InventoryRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InventoryRequestReviewed extends Notification
{
    use Queueable;

    public function __construct(private readonly InventoryRequest $inventoryRequest)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $this->inventoryRequest->loadMissing(['medicine', 'reviewer']);

        $approved = $this->inventoryRequest->status === 'approved';
        $medicine = $this->inventoryRequest->medicine?->name ?? 'your requested medicine';

        return [
            'title' => $approved ? 'Medicine request accepted' : 'Medicine request rejected',
            'message' => $approved
                ? sprintf(
                    'Your request for %s has been accepted. Approved quantity: %s.',
                    $medicine,
                    number_format((int) $this->inventoryRequest->quantity_approved)
                )
                : sprintf(
                    'Your request for %s was rejected. Reason: %s',
                    $medicine,
                    $this->inventoryRequest->review_note ?: 'No reason provided.'
                ),
            'request_id' => $this->inventoryRequest->id,
            'medicine' => $medicine,
            'quantity_requested' => $this->inventoryRequest->quantity_requested,
            'quantity_approved' => $this->inventoryRequest->quantity_approved,
            'status' => $this->inventoryRequest->status,
            'review_note' => $this->inventoryRequest->review_note,
            'reviewed_by' => $this->inventoryRequest->reviewer?->full_name ?? $this->inventoryRequest->reviewer?->name,
            'reviewed_at' => optional($this->inventoryRequest->reviewed_at)?->toDateTimeString(),
            'action_url' => route('dashboard.requests.index', ['status' => $this->inventoryRequest->status]),
        ];
    }
}
