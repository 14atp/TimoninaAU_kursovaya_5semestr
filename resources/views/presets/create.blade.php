@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Создать пресет</h1>
    <form action="{{ route('web.presets.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Настройки (JSON)</label>
            <textarea name="payload" class="form-control" required placeholder='{"theme":"dark"}'></textarea>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_public" class="form-check-input" value="1">
            <label class="form-check-label">Сделать публичным</label>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('web.presets.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection