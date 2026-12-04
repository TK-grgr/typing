<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Result;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profiles = User::with('result')->where('id',Auth::id())->first();
        $results = Result::where('id',Auth::id())->get();
        $totalcorrect = Result::where('user_id',Auth::id())->sum('correct');
        $totalmiss = Result::where('user_id',Auth::id())->sum('miss');
        $avgscore = Result::where('user_id',Auth::id())->avg('score');
        $avgscore = $avgscore ? round($avgscore) : 0;
        $longPractice = Result::where('user_id', Auth::id())->whereHas('question', function ($query) {
        $query->where('level', 1)
              ->where('type', 1);
        })->max('score');
        $shortPractice = Result::where('user_id', Auth::id())->whereHas('question', function ($query) {
        $query->where('level', 1)
              ->where('type', 2);
        })->max('score');
        $longGame = Result::where('user_id', Auth::id())->whereHas('question', function ($query) {
        $query->where('level', 2)
              ->where('type', 1);
        })->max('score');
        $shortGame = Result::where('user_id', Auth::id())->whereHas('question', function ($query) {
        $query->where('level', 2)
              ->where('type', 2);
        })->max('score');
        return view('profile.index',compact('profiles','longPractice','shortPractice','longGame','shortGame','totalcorrect','totalmiss','avgscore'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
