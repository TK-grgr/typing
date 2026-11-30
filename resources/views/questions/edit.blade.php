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