<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function wishlistedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }

    public function imageUrl(): string
    {
        // Backward compatible: prefer first product image if exists.
        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            $path = str_replace('\\', '/', (string) $this->images->first()->path);
            return asset('storage/'.ltrim($path, '/'));
        }
        if (! $this->image) {
            return asset('images/placeholder-product.svg');
        }

        $path = str_replace('\\', '/', (string) $this->image);
        return asset('storage/'.ltrim($path, '/'));
    }
}
