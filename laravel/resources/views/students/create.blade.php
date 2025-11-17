@extends('layouts.app')

@section('title', 'Добавить студента')

@section('content')
    <h1>Добавить студента в {{ $group->title }}</h1>

    <form action="{{ route('groups.students.store', $group) }}" method="POST">
        @csrf

        <label>Фамилия:</label>
        <input type="text" name="surname">

        <br><br>

        <label>Имя:</label>
        <input type="text" name="name">

        <br><br>

        <button type="submit">Создать</button>
    </form>

    <p><a href="{{ route('groups.show', $group) }}">← Назад</a></p>
@endsection
