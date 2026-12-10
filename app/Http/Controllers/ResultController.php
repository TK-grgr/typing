<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Result;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $allowedColumns = [
            'level',
            'score',
            'correct',
            'miss',
            'input_time',
            'created_at',
        ];

        $sortableColumns = [
            'level' => 'タイピングタイプ',
            'score' => 'スコア',
            'correct' => '入力数',
            'miss' => 'ミス数',
            'input_time' => '入力時間',
            'created_at' => '入力日',
        ];
        if(!in_array($sort, $allowedColumns)){
            $sort = 'created_at';
        }

        $query = Result::with(['user', 'question'])->join('questions', 'results.question_id', '=', 'questions.id')->where('results.user_id', Auth::id());
        if ($sort === 'level') {
            $query->orderBy('questions.level', $direction);
        } else {
            $query->orderBy("results.$sort", $direction);
        }

    $results = $query->select('results.*')->get();
        return view('result.index',compact('results','sort','direction','sortableColumns'));
        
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
        $result = Result::with([
        'question',
        'user'
    ])->findOrFail($id);

    return view(
        'result.show',
        compact('result')
    );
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
