<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Tambahkan ini

class Catatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'isi',
        'user_id', // Penting
    ];

    /**
     * Dapatkan data user pemilik catatan ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}