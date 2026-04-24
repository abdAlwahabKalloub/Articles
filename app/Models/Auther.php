<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class Auther extends Authenticatable
{
    use Notifiable;
    protected $fillable = [
        'email',
        'password',
        'image'
    ];

      public function user(){
        return $this->morphOne(User::class , 'actor' , 'actor_type' , 'actor_id' , 'id');
    }

     public function articles(){
        return $this->hasMany(Article::class);
    }
}
