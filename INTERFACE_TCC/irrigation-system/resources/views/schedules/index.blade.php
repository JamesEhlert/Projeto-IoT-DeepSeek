<!-- resources/views/schedules/index.blade.php -->
@extends('layouts.layout')

@section('content')
<h1>Lista de Agendamentos</h1>
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">Criar Agendamento</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if (isset($error))
    <div class="alert alert-danger">{{ $error }}</div>
@endif

@php
    // Mapeamento dos dias da semana do inglês para o português (sem "feira")
    $daysOfWeekTranslation = [
        'Monday' => 'Segunda',
        'Tuesday' => 'Terça',
        'Wednesday' => 'Quarta',
        'Thursday' => 'Quinta',
        'Friday' => 'Sexta',
        'Saturday' => 'Sábado',
        'Sunday' => 'Domingo',
    ];
@endphp

<table class="table table-bordered text-center"> <!-- Adiciona classes para centralizar o conteúdo -->
    <thead class="table-dark">
        <tr>
            <th>ID do Agendamento</th>
            <th>Data de Criação</th>
            <th>Dispositivo</th>
            <th>Horário de Início</th>
            <th>Duração (minutos)</th>
            <th>Dias da Semana</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($schedules as $schedule)
            <tr>
                <td>{{ $schedule['ScheduleID'] }}</td>
                <td>{{ \Carbon\Carbon::parse($schedule['CreatedAt'])->format('d/m/Y') }}</td> <!-- Formata para exibir apenas a data -->
                <td>{{ $schedule['DeviceID'] }}</td>
                <td>{{ \Carbon\Carbon::parse($schedule['StartTime'])->format('H:i') }}</td> <!-- Formata para exibir apenas a hora e o minuto -->
                <td>{{ $schedule['Duration'] }}</td>
                <td>
                    @php
                        // Convertendo os dias da semana para português sem "feira"
                        $days = explode(',', $schedule['DaysOfWeek']);
                        $translatedDays = array_map(fn($day) => $daysOfWeekTranslation[trim($day)] ?? $day, $days);
                        echo implode(', ', $translatedDays);
                    @endphp
                </td>
                <td>
                    <form action="{{ route('schedules.destroy', $schedule['ScheduleID']) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Deletar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Nenhum agendamento encontrado.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Botão para voltar à página inicial -->
<a href="{{ route('home') }}" class="btn btn-secondary mb-3">Voltar para a Tela Inicial</a>
@endsection
