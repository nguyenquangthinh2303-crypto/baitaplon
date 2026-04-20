<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'image'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function imageUrl(): string
    {
        if (! $this->image) {
            return asset('images/placeholder-product.svg');
        }

        $path = str_replace('\\', '/', (string) $this->image);
        return asset('storage/'.ltrim($path, '/'));
    }
}
