<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\Documentation;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPresences = Presence::count();          // total rapat
        $totalDocumentations = Documentation::count(); // total dokumentasi

        return view('admin.dashboard', compact('totalPresences', 'totalDocumentations'));
    }
}
