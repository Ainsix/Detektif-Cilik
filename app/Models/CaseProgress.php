<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseProgress extends Model
{
    // Nama tabel ditulis manual karena Laravel akan menebak 'case_progresses'
    protected $table = 'case_progress';

    protected $fillable = ['user_id', 'case_no'];
}
