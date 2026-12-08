<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return self::fallbackImageUrl();
        }

        $path = ltrim($this->image_path, '/');

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $this->image_path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }

    public static function fallbackImageUrl(): string
    {
        return 'data:image/svg+xml;utf8,' . rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400">'
            . '<rect width="400" height="400" fill="#fff5f0"/>'
            . '<g fill="none" stroke="#d73211" stroke-width="10" stroke-linecap="round" stroke-linejoin="round">'
            . '<path d="M128 150h144l-10 126a16 16 0 0 1-16 14H154a16 16 0 0 1-16-14l-10-126Z"/>'
            . '<path d="M168 170v-24a32 32 0 0 1 64 0v24"/>'
            . '</g>'
            . '<text x="200" y="334" text-anchor="middle" fill="#b3240a" font-family="Arial,sans-serif" font-size="22" font-weight="700">LokalMart</text>'
            . '</svg>'
        );
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function isSeederImage(): bool
    {
        if ($this->image_path === null) {
            return false;
        }

        $path = ltrim($this->image_path, '/');

        return str_starts_with($path, 'products/seed-') || str_starts_with($path, 'images/products/');
    }
}
