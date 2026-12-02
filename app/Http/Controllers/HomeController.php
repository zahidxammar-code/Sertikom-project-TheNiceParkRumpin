<?php

namespace App\Http\Controllers;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $tickets = Ticket::query()
            ->active()
            ->orderBy('price')
            ->take(3)
            ->get();

        $schoolPackages = SchoolPackage::query()
            ->active()
            ->orderBy('price_per_student')
            ->take(3)
            ->get();

        return view('home', compact('tickets', 'schoolPackages'));
    }
}
