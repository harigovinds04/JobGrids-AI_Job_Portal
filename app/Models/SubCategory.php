<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;

    protected $table = 'subcategories';

    protected $primaryKey = 'subcategory_id';

    protected $fillable = [
        'category_id',
        'subcategory_name',
        'status',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isPaused(): bool
    {
        return $this->status === 'paused';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public $timestamps = true;

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}