<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Snack extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'category',
        'category_id',
        'sugar_per_100g',
        'calories_per_100g',
        'serving_size_g',
        'sugar_per_serving',
        'calories_per_serving',
        'image_url',
        'description',
        'ingredients',
        'barcode',
        'is_active',
    ];

    protected $casts = [
        'sugar_per_100g'      => 'float',
        'calories_per_100g'   => 'float',
        'serving_size_g'      => 'float',
        'sugar_per_serving'   => 'float',
        'calories_per_serving'=> 'float',
        'is_active'           => 'boolean',
    ];

    public function sugarLogs()
    {
        return $this->hasMany(SugarLog::class);
    }

    /**
     * Snack yaang ini masuk dalam satu kategori (FK ke-3)
     */
    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }

    /**
     * Nama kategori: ambil dari relasi kalau ada, fallback ke string lama
     */
    public function getCategoryNameAttribute(): string
    {
        return $this->category
            ? $this->category->name
            : ($this->attributes['category'] ?? '-');
    }

    public function getRiskLevelAttribute(): string
    {
        $sugarPer100 = $this->sugar_per_100g;
        if ($sugarPer100 <= 5)  return 'low';      // hijau
        if ($sugarPer100 <= 15) return 'medium';   // kuning
        return 'high';                              // merah
    }

    public function getRiskLabelAttribute(): string
    {
        return match ($this->risk_level) {
            'low'    => 'Rendah Gula',
            'medium' => 'Sedang',
            'high'   => 'Tinggi Gula',
        };
    }

    public function getRiskColorAttribute(): string
    {
        return match ($this->risk_level) {
            'low'    => '#22c55e',
            'medium' => '#f59e0b',
            'high'   => '#ef4444',
        };
    }

    public function getSugarForAmountAttribute(): float
    {
        return 0;
    }

    public function calculateSugarForAmount(float $grams): float
    {
        return round(($this->sugar_per_100g / 100) * $grams, 2);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('brand', 'like', "%{$search}%")
              ->orWhere('category', 'like', "%{$search}%");
        });
    }
}
