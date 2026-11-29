@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Редактировать пресет</h1>
    <form action="{{ route('web.presets.update', $preset) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" class="form-control" value="{{ $preset->name }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control">{{ $preset->description }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Настройки (JSON)</label>
            <textarea name="payload" class="form-control" required>{{ json_encode($preset->payload) }}</textarea>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_public" class="form-check-input" value="1" {{ $preset->is_public ? 'checked' : '' }}>
            <label class="form-check-label">Сделать публичным</label>
        </div>
        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('web.presets.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection