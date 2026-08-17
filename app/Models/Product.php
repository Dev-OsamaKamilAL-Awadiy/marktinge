<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id', 'name', 'description', 'category', 'price', 'quantity',
        'image', 'is_out_of_stock',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'is_out_of_stock' => 'boolean',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isAvailable(): bool
    {
        return ! $this->is_out_of_stock && $this->quantity > 0;
    }
}
