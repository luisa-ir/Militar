<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    //relacion muchos a muchos con soldiers
    protected $fillable =['actividad_servicio'];
    public function soldiers(){
        return $this->belongsToMany(Soldier::class, 'soldier_services', 'service_id', 'soldier_id');
    }
}
