@extends('layouts.app')

@section('title', 'Создать группу')

@section('content')
    <h1>Создать группу</h1>

    <form method="POST" action="{{ route('groups.store') }}">
        @csrf

        <label>Название группы: </label>
        <input type="text" name="title">

        <br><br>

        <label>Дата начала: </label>
        <input type="date" name="start_from">

        <br><br>

        <label>
            <input type="checkbox" name="is_active">
            Группа начала обучение
        </label>

        <br><br>

        <button type="submit">Создать</button>
    </form>

    <p><a href="{{ route('groups.index') }}">← Назад</a></p>
@endsection
