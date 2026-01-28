<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory, Searchable;

    protected $casts = [
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
        'images' => 'array',
        'tags' => 'array',
    ];

    protected $fillable = [
        'name',
        'barcode',
        'thumbnail',
        'images',
        'category',
        'brand',
        'warrantyInformation',
        'availabilityStatus',
        'rating',
        'tags',
        'price',
        'description',
        'quantity',
    ];

    public function toSearchableArray()
    {
        return array_merge($this->toArray(), [
            'id' => (string) $this->id,
            'name' => (string) $this->name,
            'category' => (string) $this->category,
            'brand' => (string) $this->brand,
            'description' => (string) $this->description,
            'created_at' => $this->created_at->timestamp,
        ]);
    }

    public function orderItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\OrderItem::class);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return $this->thumbnail;
        }

        return 'https://dummyjson.com/image/400x200/282828?fontFamily=pacifico&text='.urlencode($this->name);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->availabilityStatus !== 'out of stock';
    }

    public function getStockAttribute(): int
    {
        return $this->quantity ?? 0;
    }
    
    protected static function booted()
    {
        static::saving(function (Product $product) {
            if (blank($product->thumbnail)) {
                $product->thumbnail = 'https://dummyjson.com/image/400x200/282828?fontFamily=pacifico&text=' . urlencode($product->name);
            }
        });
    }
}
