<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'type',
        'position',
        'password',
    ];
//    public function requestKala()
//    {
//        return $this->hasMany(Requestkala::class);
//    }

    public function usertype()
    {
        return $this->belongsTo(usertype::class,'usertype_id');
    }

    public function isuser()
    {
        if($this->usertype_id===6){
            return true;
        }
        return false;
    }
    public function isresid(){
        if($this->usertype_id===4){
            return true;
        }
        return false;
    }



    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
