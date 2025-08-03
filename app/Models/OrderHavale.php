<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderHavale extends Model
{
    use HasFactory;
    public function kala()
    {
        return $this->belongsTo(Kala::class);
    }
}
