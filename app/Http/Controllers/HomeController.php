<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Trainer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Home page view displaying active gym services and trainers
    public function index()
    {
        $services = Service::where('isActive', true)->get();
        $trainers = Trainer::all();
        return view('pages.home', compact('services', 'trainers'));
    }

    // Package details page displaying a single package
    public function packageDetails($id)
    {
        $package = Service::findOrFail($id);
        return view('pages.package-details', compact('package'));
    }
}
