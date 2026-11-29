<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiStaff extends Model
{
    protected $table = "absensi";

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
