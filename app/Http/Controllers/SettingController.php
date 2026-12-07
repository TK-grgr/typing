<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('setting.edit',compact('user'));
    }

    public function update(
        Request $request
    )
    {
        User::where('id', Auth::id())->update([
        'showkana'  => $request->has('showkana'),
        'showroman' => $request->has('showroman'),
        'sound'     => $request->has('sound'),
        'theme'     => $request->theme,
    ]);

        return redirect()
            ->route('setting.edit')
            ->with(
                'success',
                '設定を保存しました。'
            );
    }
}
