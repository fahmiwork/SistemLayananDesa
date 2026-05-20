<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dashboard()
    {
        // Karena kamu minta data biasa tanpa database, kita set angka hardcode langsung dari controller
        $services = Service::get();

        return view('home', compact('services'));
    }
}
