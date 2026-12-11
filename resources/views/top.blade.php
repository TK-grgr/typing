@php
use Illuminate\Support\Facades\Auth;
@endphp
@extends('layouts.app') 
@section('main') 
 <!DOCTYPE html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="home-style.css">
</head>
<body>
    @if(session('message'))
        <div class="success-message">
            {{ session('message') }}
        </div>
    @endif
    <a href="{{ route('Profile.index') }}" class="profi">{{ $name }}</a>
    <div class="b1">
        <button class="b1-main" onclick="location.href='{{ route('typing.select') }}'">タイピング</button>
        <button class="b1-sab" onclick="location.href='{{ route('Rank.index') }}'">🏆</button>
    </div>
    <button class="b2"onclick="location.href='{{ route('questions.create') }}'">メニュー作成</button>
    <button class="b2"onclick="location.href='{{ route('contact.create') }}'">バグ報告・要望</button>
    @if (Auth::check() && Auth::user()->role == 1)
    <button class="b2"onclick="location.href='{{ route('admin.index') }}'">設定・管理</button>
    @endif
</body>
<style>

.profi {
    display: block;
    width: 120px;
    padding: 15px 20px;
    background-color: #D9D9D9;
    color: black;
    text-decoration: none;
    border-radius: 5px 0 0 5px;
    margin-top: 2%;
    margin-left: auto;
    margin-right: 0%;
}

button{
    border-radius: 5px;
    background-color: #D9D9D9;
    height: 75px; 
}

.b1 {
    margin-left: 38.3%;
    margin-top: 4%;
}

.b1-main {
    /* margin-right: 5%; */
    margin-right: 27px;
    width: 220px;
}

.b1-sab {
    margin-right: auto;
    width: 75px;
}

.b2 {
    margin-top: 3%;
    margin-left: 38.3%;
    display: block;
    width: 325px;
}
</style>
@endsection
