@extends('layouts.app')

@section('title', $group->title)

@section('content')
    <h1>{{ $group->title }}</h1>

    <p>Дата начала: {{ $group->start_from }}</p>
    <p>Статус: {{ $group->is_active ? 'активна' : 'не активна' }}</p>

    <h2>Студенты</h2>

    <a href="{{ route('groups.students.create', $group) }}">Добавить студента</a>

    <ul>
        @forelse ($group->students as $student)
            <li>
                <a href="{{ route('groups.students.show', [$group, $student]) }}">
                    {{ $student->surname }} {{ $student->name }}
                </a>
            </li>
        @empty
            <li>Пока нет студентов</li>
        @endforelse
    </ul>

    <p><a href="{{ route('groups.index') }}">← Назад</a></p>
@endsection
