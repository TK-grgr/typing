@extends('layouts.app') 
@section('main') 
<div class="wrapper">
<div class="blank"></div>
    <div class="admin-tabs">
        <a class="admin-tab" href={{ route('admin.index') }}>ユーザー管理</a>
        <a class="admin-tab" href="{{ route('questions.index') }}">タイピングメニュー管理</a>
        <a class="admin-tab active" href="{{ route('contact.index') }}">バグ報告・要望管理</a>
    </div>
    <h2>意見・要望管理</h2>
    <table class="admin-table">
        <tr>
            <th>タイトル</th>
            <th>要望・バグ</th>
            <th>投稿ユーザー</th>
            <th>状態</th>
            <th>日時</th>
        </tr>
        @foreach($contacts as $contact)
        <tr>
            <td><a href="{{ route('contact.show',$contact->id) }}">{{ $contact->title }}</a></td>
            <td>@if ($contact->type === 1)バグ@else 要望@endif</td>
            <td>{{ $contact->user->name }}</td>
            <td>@if ($contact->status === 1)未確認
            @elseif ($contact->status === 2)確認中
            @elseif ($contact->status === 3)対応済み
            @elseif ($contact->status === 4)却下
            @endif</td>
            <td>{{ $contact->created_at->format('Y/m/d') }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection