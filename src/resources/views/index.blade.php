@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<!-- 成功アラート -->
<div class="todo__alert">
    <div class="todo__alert--success">
        Todoを作成しました
    </div>
</div>

<!-- Todoコンテンツ -->
<div class="todo__content">
    <!-- 作成フォーム -->
    <form class="create-form">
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
             <tr class="todo-table__row">
                <td class="todo-table__item">
                    <form action="" class="update-form">
                        <!-- Todo内容 -->
                        <div class="update-form__item">
                            <input type="text" name="content" value="test" class="update-form__item-input">
                        </div>
                        <!-- 更新ボタン -->
                        <div class="update-form__button">
                            <button class="update-form__button-submit" type="submit">更新</button>
                        </div>
                    </form>
                </td>
                <td class="todo-table__item">
                    <!-- 削除ボタン -->
                    <form action="" class="delete-form">
                        <div class="delete-form__button">
                            <button class="delete-form__button-submit" type="submit">削除</button>
                        </div>
                    </form>
                </td>
            </tr>
            <!-- ３行目 -->
            <tr class="todo-table__row">
                <td class="todo-table__item">
                    <form action="" class="update-form">
                        <div class="update-form__item">
                            <input type="text" class="update-form__item-input" name="content" value="test2">
                        </div>
                        <div class="update-form__button">
                            <button class="update-form__button-submit" type="submit">更新</button>
                        </div>
                    </form>
                </td>
                <td class="todo-table__item">
                    <form action="" class="delete-form">
                        <div class="delete-form__button">
                            <button class="delete-form__button-submit" type="submit">削除</button>
                        </div>
                    </form>
                </td>
            </tr>
        </table>
    </div>
</div>
@endsection