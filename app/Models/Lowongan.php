<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'dept_id');
    }

    protected $table = 'lowongan';
}
