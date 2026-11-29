@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Мои пресеты</h1>
        <a href="{{ route('web.presets.create') }}" class="btn btn-primary">Создать пресет</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($presets->isEmpty())
        <p>У вас пока нет пресетов.</p>
    @else
        <div class="row">
            @foreach($presets as $preset)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $preset->name }}</h5>
                            <p class="card-text">{{ $preset->description }}</p>
                            <p class="text-muted small">Автор: {{ $preset->user->name }}</p>
                            <p class="text-muted">Публичный: {{ $preset->is_public ? 'Да' : 'Нет' }}</p>
                            <a href="{{ route('web.presets.show', $preset) }}" class="btn btn-sm btn-info">Смотреть</a>
                            <a href="{{ route('web.presets.edit', $preset) }}" class="btn btn-sm btn-warning">Редактировать</a>
                            <form action="{{ route('web.presets.destroy', $preset) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection