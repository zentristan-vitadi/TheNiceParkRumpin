<?php

namespace App\Http\Controllers;

use App\Models\SchoolPackage;
use Illuminate\View\View;

class SchoolPackageController extends Controller
{
    public function show(SchoolPackage $schoolPackage): View
    {
        if (! $schoolPackage->is_active) {
            abort(404, 'Paket sekolah tidak ditemukan atau sedang tidak aktif.');
        }

        return view('school-packages.show', compact('schoolPackage'));
    }
}
