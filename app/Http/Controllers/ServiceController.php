<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('pages.services.index');
    }

    public function dedicatedContractCarriage(): View
    {
        return view('pages.services.dedicated-contract-carriage');
    }

    public function carrierServiceConsulting(): View
    {
        return view('pages.services.carrier-service-consulting');
    }

    public function expedites(): View
    {
        return view('pages.services.expedites');
    }
}

