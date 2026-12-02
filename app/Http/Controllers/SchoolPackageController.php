<?php

namespace App\Http\Controllers;

use App\Models\SchoolPackage;
use Illuminate\View\View;

class SchoolPackageController extends Controller
{
    public function index(): View
    {
        $packages = SchoolPackage::query()
            ->active()
            ->orderBy('price_per_student')
            ->paginate(9);

        return view('school-packages.index', compact('packages'));
    }

    public function show(SchoolPackage $schoolPackage): View
    {
        abort_unless($schoolPackage->is_active, 404);

        return view('school-packages.show', compact('schoolPackage'));
    }
}
