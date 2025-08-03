<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requestkala extends Model
{
    use HasFactory;
//    protected $table = 'requestkalas';
    public function kala()
    {
        return $this->belongsTo(Kala::class);
    }
    public function user()
    {
        return $this->belongsTo(user::class);
    }
//    public function user()
//    {
//        return $this->belongsTo(user::class);
//    }
}
