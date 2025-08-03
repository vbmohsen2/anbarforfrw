<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptDraft extends Model
{
    public function kala()
    {
        return $this->belongsTo(Kala::class);
    }
    use HasFactory;
}
