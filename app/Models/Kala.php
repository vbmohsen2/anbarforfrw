<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kala extends Model
{
    use HasFactory;

    public function kalatype()
    {
        return $this->belongsTo(Kalatype::class,'kalatype_id');
    }
//    public function requestkala()
//    {
//        return $this->hasMany(Requestkala::class);
//    }

}

