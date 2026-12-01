<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    protected $casts = ['is_preorder' => 'boolean', 'is_active' => 'boolean'];

    public function getRouteKeyName(): string { return 'slug'; }
    public function images() { return $this->hasMany(ProductImage::class); }
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
