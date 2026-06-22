<?php

namespace App\Notifications;

use App\Models\InventoryRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InventoryRequestSubmitted extends Notification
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
        $this->inventoryRequest->loadMissing(['medicine', 'requester']);

        return [
            'title' => 'New medicine request awaiting approval',
            'message' => sprintf(
                '%s requested %s unit(s) of %s for Procurement Officer review.',
                $this->inventoryRequest->requester?->full_name ?? $this->inventoryRequest->requester?->name ?? 'A pharmacist',
                number_format($this->inventoryRequest->quantity_requested),
                $this->inventoryRequest->medicine?->name ?? 'a medicine'
            ),
            'request_id' => $this->inventoryRequest->id,
            'medicine' => $this->inventoryRequest->medicine?->name,
            'quantity_requested' => $this->inventoryRequest->quantity_requested,
            'priority' => $this->inventoryRequest->priority,
            'status' => $this->inventoryRequest->status,
            'action_url' => route('dashboard.requests.index', ['status' => 'pending']),
        ];
    }
}
