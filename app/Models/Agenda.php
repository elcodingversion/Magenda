<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'judul', 'deskripsi', 'kategori', 'target_audiens', 'tanggal_mulai', 'tanggal_selesai', 'lokasi'])]
class Agenda extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
        ];
    }

    /**
     * Relasi ke pembuat Agenda (User)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
