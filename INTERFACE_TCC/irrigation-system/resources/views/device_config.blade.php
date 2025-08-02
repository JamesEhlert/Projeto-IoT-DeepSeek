<!-- resources/views/device_config.blade.php -->
@extends('layouts.layout')

@section('content')
<h1>Configuração do Dispositivo</h1>
<form action="{{ route('device.config.store') }}" method="POST" class="mt-4">
    @csrf
    <div class="mb-3 row">
        <label for="description" class="form-label col-sm-3">Descrição do Dispositivo</label>
        <div class="col-sm-6">
            <input type="text" class="form-control form-control-sm" id="description" name="description" required>
        </div>
    </div>
    <div class="mb-3 row">
        <label for="max_humidity" class="form-label col-sm-3">Valor Máximo de Umidade (%)</label>
        <div class="col-sm-3">
            <input type="number" class="form-control form-control-sm" id="max_humidity" name="max_humidity" min="0" max="100" required>
        </div>
    </div>
    <button type="submit" class="btn btn-success">Salvar Configuração</button>
</form>
@endsection
