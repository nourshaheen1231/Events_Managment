<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded=[];
    public function user(){
        return $this->belongsToMany(User::class,'users');
    }
}
