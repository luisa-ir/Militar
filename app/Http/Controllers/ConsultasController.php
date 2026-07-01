<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Soldier;

class ConsultasController extends Controller
{
    public function soldadoConServicios()
    {
        $soldados = Soldier::conServicios()->get();
        return response()->json($soldados);
    }


    //
    public function soldadoCompleto(){
        $soldados = Soldier::conDetallesMilitar()->get();
        return response()->json($soldados);
    }

}
