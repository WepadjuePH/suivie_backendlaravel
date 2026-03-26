<?php

namespace App\Http\Controllers\Web;

use App\Models\Concours;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $concours = Concours::whereIn('status', ['en_cours', 'a_venir'])->orderBy('date_debut', 'desc')->get();
        return view('home', compact('concours'));
    }
}
