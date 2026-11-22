<?php

namespace App\Http\Controllers;

use App\Models\DiagramGeneration;
use App\Models\DiagramAudit;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function history()
    {
        $generations = DiagramGeneration::latest()->paginate(10, ['*'], 'gen_page');
        $audits = DiagramAudit::latest()->paginate(10, ['*'], 'audit_page');

        return view('history', compact('generations', 'audits'));
    }
}
