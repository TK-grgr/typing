<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Profiler\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TopController extends Controller
{
    public function index()
    {
        $name = Auth::user()->name;
        return view('top',compact('name'));
    }
}
