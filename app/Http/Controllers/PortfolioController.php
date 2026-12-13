<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio.index', ['portfolios' => Portfolio::latest()->paginate(12), 'clients' => Client::all()]);
    }
}
