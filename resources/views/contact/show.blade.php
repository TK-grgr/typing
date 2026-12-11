@extends('layouts.app')

@section('main')

<div class="wrapper">
    <h1>要望・バグ報告詳細</h1>
    <div class="edit-card">
        <form action="{{ route('contact.update', $contact->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="contact-group">
                <div>タイトル:{{ $contact->title }}</div>
                <div>タイプ:@if($contact->type === 1)バグ@else 要望@endif</div>
                <div>詳細情報:{{ $contact->opinion }}</div>
                <div>
                <label>進捗</label>
                    <select name="status">
                        <option value="1"{{ $contact->status == 1 ? 'selected' : '' }}>未確認</option>
                        <option value="2"{{ $contact->status == 2 ? 'selected' : '' }}>対応中</option>
                        <option value="3"{{ $contact->status == 3 ? 'selected' : '' }}>対応済み</option>
                        <option value="4"{{ $contact->status == 4 ? 'selected' : '' }}>却下</option>
                    </select>
                </div>
            </div>
                <div class="btn-area">
                    <a href="{{ route('contact.index') }}" class="back-btn">一覧へ戻る</a>
                    <button type="submit" class="save-btn">変更を保存</button>
                </div>
        </form>
        <div class="danger-box">
            <h3>投稿削除</h3>
            <form action="{{ route('contact.destroy', $contact->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn" onclick="return confirm('本当に削除しますか？')">投稿を削除する</button>
            </form>
        </div>
    </div>
</div>
@endsection