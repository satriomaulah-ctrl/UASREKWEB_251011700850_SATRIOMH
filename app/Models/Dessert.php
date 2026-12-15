<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    public const KATEGORI = ['Cake', 'Cheesecake', 'Pudding', 'Pastry', 'Ice Cream', 'Lainnya'];

    protected $table = 'desserts';
    protected $primaryKey = 'id_dessert';

    protected $fillable = ['gambar', 'nama_dessert', 'komposisi', 'harga', 'kategori'];

    public function getGambarUrlAttribute(): string
    {
        return asset('storage/' . $this->gambar);
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
