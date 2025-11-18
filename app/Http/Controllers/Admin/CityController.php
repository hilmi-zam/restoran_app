<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CityController extends Controller
{
    public function AllCity()
    {
        return view('admin.city.all_city'); // pastikan view ada
    }
}
