<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::active()->ordered()->get();
        $tickets = Ticket::active()->get();
        $schoolPackages = SchoolPackage::active()->get();

        return view('home.index', compact('facilities', 'tickets', 'schoolPackages'));
    }
}
