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
    <div class="blank"></div>
    <div class="blank"></div>
        <div class="profile">
            <div class="profile-top">
            <h2>ユーザー名:{{ $profiles->name }}</h2>
            <a class="profile-btn" href="{{ route('result.index') }}">過去の記録</a>
            </div>
            <div class="blank"></div>
    <div class="blank"></div>
    <div class="blank"></div>
        </div>
</div>
@endsection