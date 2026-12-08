<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            ActivityLog::create([
                'subject_type' => Order::class,
                'subject_id' => $order->id,
                'action' => 'status_changed',
                'old_value' => $order->getOriginal('status'),
                'new_value' => $order->status,
                'user_id' => Auth::id(),
            ]);
        }
    }
}
