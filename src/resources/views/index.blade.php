@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<!-- 成功アラート -->
<div class="todo__alert">
    @if (session('success'))
        <div class="todo__alert--success">
            {{ session('success') }}
        </div>
    @endif
    <!-- バリデーション -->
    @if ($errors->any())
    <div class="todo__alert--error">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>

<!-- Todoコンテンツ -->
<div class="todo__content">
    <!-- 作成フォーム -->
    <form class="create-form" action="/todos" method="post">
    @csrf
        <div class="create-form__item">
            <input type="text" class="create-form__item-input" name="content">
        </div>
        <div class="create-form__button">
            <button type="submit" class="create-form__button-submit">作成</button>
        </div>
    </form>

<!-- Todo テーブル -->
    <div class="todo-table">
        <!-- テーブルの中身 -->
        <table class="todo-table__inner">
            <!-- １行目 -->
            <tr class="todo-table__row">
                <th class="todo-table__header">Todo</th>
            </tr>
            <!-- ２行目 -->
             @foreach ($todos as $todo)
             <tr class="todo-table__row">
                <td class="todo-table__item">
                    <form action="/todos/update" method="post" class="update-form">
                        @method('PATCH')
                        @csrf
                        <input type="hidden" name="id" value="{{ $todo->id }}">
                        <!-- Todo内容 -->
                        <div class="update-form__item">
                            <input class="update-form__item-input" type="text" name="content" value="{{ $todo->content }}" >
                        </div>
                        <!-- 更新ボタン -->
                        <div class="update-form__button">
                            <button class="update-form__button-submit" type="submit">更新</button>
                        </div>
                    </form>
                </td>
                <td class="todo-table__item">
                    <!-- 削除ボタン -->
                    <form action="/todos/delete" method="post" class="delete-form">
                        @method('DELETE')
                        @csrf
                        <div class="delete-form__button">
                            <input type="hidden" name="id" value="{{ $todo->id }}">
                            <button class="delete-form__button-submit" type="submit">削除</button>
                        </div>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection