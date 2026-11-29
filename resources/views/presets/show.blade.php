@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $preset->name }}</h1>
    <p><strong>Описание:</strong> {{ $preset->description }}</p>
    <p><strong>Настройки:</strong></p>
    <pre>{{ json_encode($preset->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    <a href="{{ route('web.presets.index') }}" class="btn btn-secondary">Назад</a>
</div>
@endsection