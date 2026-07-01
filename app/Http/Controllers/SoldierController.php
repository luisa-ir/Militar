<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soldier;
use App\Models\ArmyCorp;
use App\Models\Quarter;
use App\Models\Company;
use App\Models\Service;

class SoldierController extends Controller
{
    //
    public function create()
    {
        $cuerpos = ArmyCorp::all();
        $cuarteles = Quarter::all();
        $companias = Company::all();
        $servicios = Service::all();

        return view('soldier.create', compact('cuerpos', 'cuarteles', 'companias', 'servicios'));
    }

    public function store(Request $request)
    {
      $soldier = Soldier::create($request->all());
      if ($request->has('services')) {$soldier->services()->attach($request->input('services'));

}
      return "¡Soldado guardado con éxito en la base de datos con sus relaciones y servicios!";
    }
}

