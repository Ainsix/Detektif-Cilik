<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetectiveCard extends Model
{
    protected $fillable = ['user_id', 'nama', 'foto'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Salin kartu ke session dengan struktur yang sama seperti sebelumnya.
     */
    public function toSession(): void
    {
        session([
            'profil' => [
                'nama' => $this->nama,
                'foto' => $this->foto,
                // ID kartu dibuat dari nomor kartu, jadi selalu sama untuk pemain yang sama
                'id'   => 'KDC-'.$this->created_at->format('Y').'-'.str_pad($this->id, 3, '0', STR_PAD_LEFT),
            ],
            'detektif_nama' => $this->nama,
        ]);
    }
}