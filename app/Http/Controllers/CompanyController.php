<?php

namespace App\Http\Controllers;
use App\Models\Company;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    //
    public function create()
    {
        return view('company.create');
    }

    public function store(Request $request)
    {
        Company::create($request->all());

        return "¡Compañía registrada con éxito!";
    }

}
