<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    //relacion uno a muchos con soldiers
     protected $fillable =['actividad'];
    public function soldiers(){
        return $this->hasMany(Soldier::class, 'company_id');
    }

}
