<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lokasi;
class LokasiController extends Controller
{
public function index()
{
    $lokasi = Lokasi::all();
    return $lokasi;
}

    public function store(Request $request)
    {
        

      $data=  Lokasi::create([
            'name' => "djiasod",
            'description' => "dasdsadk",
        ]);

        return $data;
    }
}
