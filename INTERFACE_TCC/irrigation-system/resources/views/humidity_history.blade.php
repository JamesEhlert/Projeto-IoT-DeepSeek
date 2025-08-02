@extends('layouts.layout')

@section('content')
<h1>Histórico de Leituras de Umidade</h1>
<form action="{{ route('humidity.history') }}" method="GET" class="mb-4">
    <div class="row">
        <div class="col-md-5">
            <label for="start_date" class="form-label">Data de Início:</label>
            <input type="datetime-local" name="start_date" id="start_date" class="form-control" required>
        </div>
        <div class="col-md-5">
            <label for="end_date" class="form-label">Data de Fim:</label>
            <input type="datetime-local" name="end_date" id="end_date" class="form-control" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
    </div>
</form>

<!-- Tabela para exibir os dados retornados -->
<table class="table table-bordered text-center">
    <thead class="table-dark">
        <tr>
            <th>Data/Hora</th>
            <th>Umidade (%)</th>
            <th>Device ID</th>
        </tr>
    </thead>
    <tbody>
        @if(is_array($readings) && count($readings) > 0)
            @forelse ($readings as $reading)
                @if(is_array($reading))
                    <tr>
                        <!-- Ajusta o timestamp para o fuso horário de Brasília -->
                        <td>{{ isset($reading['timestamp']) ? \Carbon\Carbon::createFromTimestamp($reading['timestamp'])->setTimezone('America/Sao_Paulo')->format('d/m/Y H:i:s') : 'N/A' }}</td>
                        <td>{{ isset($reading['humidity']) ? $reading['humidity'] : 'N/A' }}</td>
                        <td>{{ isset($reading['deviceId']) ? $reading['deviceId'] : 'N/A' }}</td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="3" class="text-center">Nenhuma leitura encontrada para o intervalo selecionado.</td>
                </tr>
            @endforelse
        @else
            <tr>
                <td colspan="3" class="text-center">Nenhum dado disponível ou erro ao carregar os dados.</td>
            </tr>
        @endif
    </tbody>
</table>

<!-- Botão para voltar à página inicial -->
<a href="{{ route('home') }}" class="btn btn-secondary mt-3">Voltar para a Tela Inicial</a>
@endsection