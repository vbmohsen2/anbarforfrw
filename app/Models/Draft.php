<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Draft extends Model
{
    public function kala()
    {
        return $this->belongsTo(Kala::class);
    }
//    public function kalatype()
//    {
//        return $this->belongsToMany(Kalatype::class,'','kala_id','kalatype_id',);
//    }
    use HasFactory;
}
