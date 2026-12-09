@extends('layouts.app')

@section('main')
<div class="box-shadow">
            <ol class="flex-box">
                <li><a href="{{ route('top') }}">HOME&emsp;</a></li><!--&emsp;で全角一文字分の空白を空けられる-->
                <li><a href="{{ route('questions.create') }}">≫&emsp;Question&emsp;</a></li>
            </ol>
        </div>
<div class="wrapper">
    <h1>タイピング問題作成</h1>

    <div class="edit-card">
        <form action="{{ route('questions.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>タイトル</label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    required>

                @error('title')
                    <div style="color:red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>モード</label>

                <select name="level" id="level">
                    <option
                        value="1"
                        {{ old('level') == '1' ? 'selected' : '' }}>
                        実践
                    </option>

                    <option
                        value="2"
                        {{ old('level') == '2' ? 'selected' : '' }}>
                        ゲーム
                    </option>
                </select>

                @error('level')
                    <div style="color:red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>問題種別</label>

                <select name="type">
                    <option
                        value="1"
                        {{ old('type') == '1' ? 'selected' : '' }}>
                        長文
                    </option>

                    <option
                        value="2"
                        {{ old('type') == '2' ? 'selected' : '' }}>
                        短文
                    </option>
                </select>

                @error('type')
                    <div style="color:red">{{ $message }}</div>
                @enderror
            </div>

            @if (Auth::check() && Auth::user()->role == 1)
                <div class="form-group">
                    <label>公開状態</label>

                    <select name="release">
                        <option
                            value="1"
                            {{ old('release') == '1' ? 'selected' : '' }}>
                            公開
                        </option>

                        <option
                            value="0"
                            {{ old('release', '0') == '0' ? 'selected' : '' }}>
                            非公開
                        </option>
                    </select>
                </div>
            @endif

            <div class="form-group">
                <label>問題文</label>

                <textarea
                    name="text"
                    rows="10"
                    required
                    placeholder="例:春の木漏れ日
桜通り
今夜は冷えますね">{{ old('text') }}</textarea>

                @error('text')
                    <div style="color:red">{{ $message }}</div>
                @enderror
            </div>

            <div
                class="form-group"
                id="readingArea"
                style="display:none;">

                <label>読み仮名</label>

                <textarea
                    name="reading"
                    rows="10"
                    placeholder="例:はるのこもれび
さくらどおり
こんやはひえますね">{{ old('reading') }}</textarea>

                @error('reading')
                    <div style="color:red">{{ $message }}</div>
                @enderror
            </div>

            <div class="btn-area">
                @if (Auth::check() && Auth::user()->role == 1)
                    <a
                        href="{{ route('questions.index') }}"
                        class="back-btn">
                        一覧へ戻る
                    </a>
                @endif

                <button
                    type="submit"
                    class="save-btn">
                    作成
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const levelSelect = document.getElementById('level');
const readingArea = document.getElementById('readingArea');

function toggleReadingArea() {

    if (levelSelect.value === '2') {
        readingArea.style.display = 'block';
    } else {
        readingArea.style.display = 'none';
    }
}

levelSelect.addEventListener(
    'change',
    toggleReadingArea
);

toggleReadingArea();
</script>

@endsection