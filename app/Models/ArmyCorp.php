<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArmyCorp extends Model
{
    // relacion uno a muchos con soldiers
    protected $fillable =['denominacion'];
    public function soldiers(){
        return $this->hasMany(Soldier::class, 'armyCorp_id');
    }
}
