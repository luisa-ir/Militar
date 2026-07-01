<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArmyCorp;

class ArmyCorpController extends Controller
{
    //
    public function create()
    {
        return view('army_corp.create');
    }

    public function store(Request $request)
    {
        ArmyCorp::create($request->all());

        return "¡registrado con éxito!";
    }
}
