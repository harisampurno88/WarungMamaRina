<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'harga', 'gambar', 'is_available'];

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

public function getGambarUrlAttribute(): ?string
{
    if (!$this->gambar) {
        return null;
    }

    if (str_starts_with($this->gambar, 'data:image') || str_starts_with($this->gambar, 'http')) {
        return $this->gambar;
    }

    return asset('storage/' . $this->gambar);
}

}
