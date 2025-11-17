@extends('layouts.app')

@section('title', $student->surname . ' ' . $student->name)

@section('content')
    <h1>{{ $student->surname }} {{ $student->name }}</h1>

    <p>Группа: {{ $group->title }}</p>

    <p><a href="{{ route('groups.show', $group) }}">← Назад к группе</a></p>
    <p><a href="{{ route('groups.index') }}">← Все группы</a></p>
@endsection
