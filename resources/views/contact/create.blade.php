@extends('layouts.app')

@section('main')
<div class="box-shadow">
            <ol class="flex-box">
                <li><a href="{{ route('top') }}">HOME&emsp;</a></li><!--&emsp;で全角一文字分の空白を空けられる-->
                <li><a href="{{ route('contact.create') }}">≫&emsp;Contact&emsp;</a></li>
            </ol>
        </div>
<div class="wrapper">
    <h1>バグ・要望投稿フォーム</h1>
    <div class="edit-card">
        <form action="{{ route('contact.store') }}"method="POST">
            @csrf
            <div class="form-group">
                <label>タイトル</label>
                <input type="text" name="title" value="{{ old('title') }}">
                @error('title')
                    <div style="color:red">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label>タイプ</label>
                <select name="type">
                    <option value="1"  {{ old('level') == '1' ? 'selected' : '' }}>バグ</option>
                    <option value="2"  {{ old('level') == '2' ? 'selected' : '' }}>要望</option>
                </select>
                @error('type')
                    <div style="color:red">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label>詳細入力</label>
                <textarea name="opinion" rows="10" placeholder="ご意見・要望・バグをご入力ください">{{ old('opinion') }}</textarea>
                    @error('opinion')
                    <div style="color:red">{{ $message }}</div>
                    @enderror
            </div>
            <div class="btn-area">
                <button type="submit" class="save-btn">送信</button>
            </div>
        </form>
    </div>
</div>
@endsection
