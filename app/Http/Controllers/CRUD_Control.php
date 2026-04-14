<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perantara;

class CRUD_Control extends Controller
{
    public function CRUD()
    {
        $perantaras = Perantara::all();
        return view('app', compact('perantaras'));
    }
}
