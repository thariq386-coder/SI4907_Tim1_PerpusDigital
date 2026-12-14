<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $hakAkses = auth()->user();
        if ($hakAkses->role == 'koordinator') {
            return view('home');
        } elseif ($hakAkses->role == 'admin') {
            return view('home');
        } elseif ($hakAkses->role == 'member') {
            return view('home-member');
        }
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
}
