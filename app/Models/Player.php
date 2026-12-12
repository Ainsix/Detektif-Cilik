<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $primaryKey = 'player_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'username',
        'display_name',
        'avatar',
        'detective_rank',
        'xp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}