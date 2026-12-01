@extends('layouts.app')

@section('main')

<div class="wrapper">

    <h1>問題編集</h1>

    <div class="edit-card">

        <form
            action="{{ route('questions.update', $question->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>
                    タイトル
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $question->title) }}">

                @error('title')
                    <div style="color:red">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label>
                    モード
                </label>

                <select name="level" id="level">

                    <option
                        value="1"
                        {{ old('level', $question->level) == 1 ? 'selected' : '' }}>
                        実践
                    </option>

                    <option
                        value="2"
                        {{ old('level', $question->level) == 2 ? 'selected' : '' }}>
                        ゲーム
                    </option>

                </select>

                @error('level')
                    <div style="color:red">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label>
                    問題種別
                </label>

                <select name="type">

                    <option
                        value="1"
                        {{ old('type', $question->type) == 1 ? 'selected' : '' }}>
                        長文
                    </option>

                    <option
                        value="2"
                        {{ old('type', $question->type) == 2 ? 'selected' : '' }}>
                        短文
                    </option>

                </select>

                @error('type')
                    <div style="color:red">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label>
                    公開状態
                </label>

                <select name="release">

                    <option
                        value="1"
                        {{ old('release', $question->release) == 1 ? 'selected' : '' }}>
                        公開
                    </option>

                    <option
                        value="0"
                        {{ old('release', $question->release) == 0 ? 'selected' : '' }}>
                        非公開
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>
                    問題文
                </label>

                <textarea
                    name="text"
                    rows="12" placeholder="例:春の木漏れ日
桜通り
今夜は冷えますね">{{ old('text', $text) }}</textarea>

                @error('text')
                    <div style="color:red">{{ $message }}</div>
                @enderror

            </div>

            <div
                class="form-group"
                id="readingArea"
                style="display:none;">

                <label>
                    読み仮名
                </label>

                <textarea
                    name="reading"
                    rows="10"
                    placeholder="例:はるのこもれび
さくらどおり
こんやはひえますね">{{ old('reading', $reading) }}</textarea>

                @error('reading')
                    <div style="color:red">{{ $message }}</div>
                @enderror

            </div>

            <div class="btn-area">

                <a
                    href="{{ route('questions.index') }}"
                    class="back-btn">
                    一覧へ戻る
                </a>

                <button
                    type="submit"
                    class="save-btn">
                    更新
                </button>

            </div>

        </form>

        <div class="danger-box">

            <h3>
                問題削除
            </h3>

            <form
                action="{{ route('questions.destroy', $question->id) }}"
                method="POST">

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="delete-btn"
                    onclick="return confirm('本当に削除しますか？')">

                    問題を削除する

                </button>

            </form>

        </div>

    </div>

</div>

<script>

const levelSelect =
    document.getElementById('level');

const readingArea =
    document.getElementById('readingArea');

function toggleReadingArea() {

    if (levelSelect.value === '2') {

        readingArea.style.display =
            'block';

    } else {

        readingArea.style.display =
            'none';

    }

}

levelSelect.addEventListener(
    'change',
    toggleReadingArea
);

toggleReadingArea();

</script>

@endsection