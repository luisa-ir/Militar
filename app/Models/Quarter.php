<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quarter extends Model
{
    //relacion uno a muchos con soldiers
     protected $fillable =['nombre', 'ubicacion'];
     public function soldiers(){
        return $this->hasMany(Soldier::class, 'quarter_id');
    }
}
