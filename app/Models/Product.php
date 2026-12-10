<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
    'category_id',
    'name',
    'description',
    'price',
    'stock',
];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function getImageUrlAttribute(): string
{
    $slug = \Illuminate\Support\Str::slug($this->name);

    foreach (['jpg', 'jpeg', 'png', 'webp', 'svg'] as $ext) {
        if (file_exists(public_path("images/products/{$slug}.{$ext}"))) {
            return asset("images/products/{$slug}.{$ext}");
        }
    }

    return asset('images/placeholder.svg');
}
}
