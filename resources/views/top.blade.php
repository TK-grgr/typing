@php
use Illuminate\Support\Facades\Auth;
@endphp
@extends('layouts.app') 
@section('main') 
<div class="wrapper">
    @if(session('message'))
        <div class="success-message">
            {{ session('message') }}
        </div>
    @endif
    <div class="flex-item">
        <a href="{{ route('typing.select') }}">タイピング</a>
        <a href="{{ route('Rank.index') }}">ランキング</a>
    </div>
    <a href="{{ route('questions.create') }}">メニュー作成</a>
    @if (Auth::check() && Auth::user()->role == 1)
        <a href="{{ route('admin.index') }}">設定管理</a>
    @endif
    
</div>
@endsection
