<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

   

    /**
     * Satu kategori punya banyak Snack (FK ke-3)
     */
    public function snacks()
    {
        return $this->hasMany(Snack::class);
    }

    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    

    public function getSnackCountAttribute(): int
    {
        return $this->snacks()->where('is_active', true)->count();
    }

    
    /**
     * Auto-generate slug dari name kalau gk di   isi
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
