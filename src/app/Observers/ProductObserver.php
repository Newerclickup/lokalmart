<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    public function updated(Product $product): void
    {
        if ($product->isDirty('stock')) {
            ActivityLog::create([
                'subject_type' => Product::class,
                'subject_id' => $product->id,
                'action' => 'stock_updated',
                'old_value' => $product->getOriginal('stock'),
                'new_value' => $product->stock,
                'user_id' => Auth::id(),
            ]);
        }
    }
}
