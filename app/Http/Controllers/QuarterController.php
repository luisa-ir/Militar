<?php

namespace App\Http\Controllers;
use App\Models\Quarter;

use Illuminate\Http\Request;

class QuarterController extends Controller
{
    //
    public function create()
    {
        return view('quarter.create');
    }

    public function store(Request $request)
    {
        Quarter::create($request->all());

        return "¡Cuartel registrado con éxito!";
    }
}
