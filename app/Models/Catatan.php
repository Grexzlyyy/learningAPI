<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    use HasFactory;

    // Pastikan nama tabel benar jika tidak 'catatan'
    protected $table = 'catatan'; 

    // Tambahkan 'user_id' di sini
    protected $fillable = ['judul', 'isi', 'user_id'];

    // Tambahkan fungsi ini
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}