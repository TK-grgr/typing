@extends('layouts.app') 
@section('main')
<div class="box-shadow">
            <ol class="flex-box">
                <li><a href="{{ route('top') }}">HOME&emsp;</a></li><!--&emsp;で全角一文字分の空白を空けられる-->
                <li><a href="{{ route('Profile.index') }}">≫&emsp;Profile&emsp;</a></li>
                <li><a href="{{ route('result.index') }}">≫&emsp;Result&emsp;</a></li>
            </ol>
        </div>
<div class="wrapper">
    <div class="blank"></div>
    <h1>タイピング履歴</h1>
    <div class="blank"></div>
    <table>
        <tr>
            <th>タイピングモード</th>
            @foreach($sortableColumns as $column => $label)

            <th>
                <a class="black-text"
                href="{{ route('result.index',[
                        'sort' => $column,
                        'direction' =>
                            ($sort === $column && $direction === 'asc')
                            ? 'desc'
                            : 'asc'
                ]) }}">

                    {{ $label }}

                <span class="sort-icon">
                @if($sort === $column)
                    {{ $direction === 'asc' ? '▲' : '▼' }}
                @else
                    ▽
                @endif
            </span>

                </a>
            </th>

            @endforeach
        </tr>
        @foreach ($results as $result)
        <tr class="center-item">
            <td>{{ $result->question->title }}</td>
            <td>{{ $result->question->level === 1 ? '実践' : 'ゲーム' }}</td>
            <td>{{ $result->score }}</td>
            <td>{{ $result->correct }}</td>
            @if ($result->question->level === 1)
            <td> - </td>
            @else
            <td>{{ $result->miss }}</td>
            @endif
            <td>{{ $result->input_time }}</td>
            <td>{{ $result->created_at->format('Y/m/d') }}</td>
        </tr>
        @endforeach
    </table>
</div> 
@endsection