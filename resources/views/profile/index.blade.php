@extends('layouts.app')

@section('main')
<div class="box-shadow">
            <ol class="flex-box">
                <li><a href="{{ route('top') }}">HOME&emsp;</a></li><!--&emsp;で全角一文字分の空白を空けられる-->
                <li><a href="{{ route('Profile.index') }}">≫&emsp;Profile&emsp;</a></li>
            </ol>
        </div>
<div class="wrapper">
    <div class="blank"></div>
    <h1 class="profile-title">プロフィール</h1>
    <div class="blank"></div>

    <div class="profile">
        <div class="profile-container">
            <h3 class="profile-border">ユーザー名: {{ $profiles->name }}</h3>
            <h3 class="profile-border">総入力数: {{ $totalcorrect }}</h3>
            <h3 class="profile-border">総ミス数: {{ $totalmiss }}</h3>
            <h3 class="profile-border">平均スコア: {{ $avgscore }}</h3>
            <a class="profile-btn" href="{{ route('result.index') }}"><h3>過去の記録</h3></a>
        </div>

        <div class="profile-container profile-right">
            <ul>
                <li class="profile-form"><h3 class="non-margin-top">最高スコア</h3></li>
                <div class="profile-form">
                    <li class="profile-title"><h3>[ 実践長文 </span>: {{ $longPractice ?? '記録なし' }} ]</h3></li>
                    &ensp;<li class="profile-title"><h3>[ 実践短文 </span>: {{ $shortPractice ?? '記録なし' }} ]</h3></li>
                </div>
                <div class="profile-form">
                    <li class="profile-title"><h3>[ ゲーム長文 </span>: {{ $longGame ?? '記録なし' }} ]</h3></li>
                    <li class="profile-title"><h3>[ ゲーム短文 </span>: {{ $shortGame ?? '記録なし' }} ]</h3></li>
                </div>
            </ul>
        </div>
    </div>
</div>
@endsection