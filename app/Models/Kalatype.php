<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kalatype extends Model
{
    use HasFactory;


//    public function kalatypes()
//    {
//        return $this->belongsToMany(KalaType::class, 'kalas_kalatypes', 'kala_id', 'kalatype_id');
//    }
//    public function kala()
//    {
//        return $this->belongsTo(kala::class,'id');
//    }
}
