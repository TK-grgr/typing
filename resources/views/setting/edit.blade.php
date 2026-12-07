@extends('layouts.app')

@section('main')
<div class="wrapper">
    <h1>設定</h1>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('setting.update') }}" method="POST">
        @csrf
        @method('PUT')

            <div class="setting-card">
            {{-- <div class="setting-row">
                <label for="showkana">かな表示</label>
                <label class="power-switch {{ $user->showkana ? 'on' : '' }}">
                    <input
                        id="showkana"
                        type="checkbox"
                        name="showkana"
                        value="1"
                        class="power-switch-input"
                        {{ $user->showkana ? 'checked' : '' }}
                    >
                    <span class="knob"></span>
                </label>
            </div>

            <div class="setting-row">
                <label for="showroman">ローマ字表示</label>
                <label class="power-switch {{ $user->showroman ? 'on' : '' }}">
                    <input
                        id="showroman"
                        type="checkbox"
                        name="showroman"
                        value="1"
                        class="power-switch-input"
                        {{ $user->showroman ? 'checked' : '' }}
                    >
                    <span class="knob"></span>
                </label>
            </div>

            <div class="setting-row">
                <label for="sound">効果音</label>
                <label class="power-switch {{ $user->sound ? 'on' : '' }}">
                    <input
                        id="sound"
                        type="checkbox"
                        name="sound"
                        value="1"
                        class="power-switch-input"
                        {{ $user->sound ? 'checked' : '' }}
                    >
                    <span class="knob"></span>
                </label>
            </div> --}}

            <div class="setting-row">
                <label for="theme">テーマ</label>
                <select id="theme" name="theme" class="theme-select">
                    <option value="light" {{ $user->theme === 'light' ? 'selected' : '' }}>
                        ライト
                    </option>
                    <option value="dark" {{ $user->theme === 'dark' ? 'selected' : '' }}>
                        ダーク
                    </option>
                </select>
            </div>
        </div>

        <div class="btn-area">
            <button type="submit" class="save-btn">設定を保存</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.power-switch-input').forEach((checkbox) => {
        const sw = checkbox.closest('.power-switch');
        if (!sw) return;

        // 初期状態を同期
        sw.classList.toggle('on', checkbox.checked);

        checkbox.addEventListener('change', () => {
            sw.classList.toggle('on', checkbox.checked);
        });
    });
});
</script>
@endsection