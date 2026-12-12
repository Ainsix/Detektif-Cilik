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
     * Salin kartu ke session. Kunci lama (telepon, id, sekolah, peran)
     * dibiarkan kosong supaya halaman lain yang masih membacanya tidak error.
     */
    public function toSession(): void
    {
        session([
            'profil' => [
                'nama'    => $this->nama,
                'foto'    => $this->foto,
            ],
            'detektif_nama'   => $this->nama,
            'detektif_avatar' => $this->user->avatar,
        ]);
    }
}