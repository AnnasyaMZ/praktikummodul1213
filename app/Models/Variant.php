<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Variant extends Model
{
    use HasFactory;

    // 1. Daftarkan kolom yang boleh diisi
    protected $fillable = [
        'product_id', 
        'name', 
        'description', 
        'processor', 
        'memory', 
        'storage'
    ];

    // 2. Relasi balik ke Product (Sesuai modul Anda)
    public function product() {
        return $this->belongsTo(Product::class);
    }
}