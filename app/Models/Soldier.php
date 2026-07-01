<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soldier extends Model
{
    use HasFactory;

    //relacion muchos a uno
    protected $fillable = ['nombre','apellido','grado','army_corp_id','quarter_id','company_id'];
    public function armycorp(){
        return $this->belongsTo(ArmyCorp::class, 'army_corp_id');
    }

    //relacion muchos a uno
    public function quarter(){
        return $this->belongsTo(Quarter::class, 'quarter_id');
    }


    public function company(){
        return $this->belongsTo(Company::class, 'company_id');

     }


    public function services(){
        return $this->belongsToMany(Service::class, 'soldier_services', 'soldier_id', 'service_id');
     }

    public function scopeConServicios($query){
        return $query->with('services');
     }

    public function scopeConDetallesMilitar($query){
        return $query->with('services');
    }
}
