@extends('layouts.app')

@section('content')
    <h1>Список групп</h1>

    <a href="{{ route('groups.create') }}">Создать новую группу</a>

    <ul>
        @forelse ($groups as $group)
            <li>
                <a href="{{ route('groups.show', $group) }}">
                    {{ $group->title }} ({{ $group->start_from }})
                </a>
                — {{ $group->is_active ? 'активна' : 'не активна' }}
            </li>
        @empty
            <li>Групп пока нет</li>
        @endforelse
    </ul>
@endsection

