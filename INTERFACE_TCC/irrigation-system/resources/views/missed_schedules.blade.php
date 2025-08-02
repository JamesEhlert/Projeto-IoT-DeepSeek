<!-- resources/views/missed_schedules.blade.php -->
@extends('layouts.layout')

@section('content')
<h1>Agendamentos Não Executados</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Tabela para exibir os agendamentos não executados -->
<table class="table table-bordered text-center"> <!-- Adiciona classes para centralizar o conteúdo -->
    <thead class="table-dark">
        <tr>
            <th>ID do Agendamento</th>
            <th>Data/Hora</th>
            <th>Motivo</th>
            <th>Device ID</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($missedSchedules as $schedule)
            <tr>
                <td>{{ $schedule['ScheduleID'] }}</td>
                <td>{{ \Carbon\Carbon::parse($schedule['Timestamp'])->format('d/m/Y H:i') }}</td>
                <td>{{ $schedule['Reason'] }}</td>
                <td>{{ $schedule['DeviceID'] }}</td>
                <td>
                    <form action="{{ route('missed.schedules.destroy', $schedule['ScheduleID']) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Excluir Registro</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Nenhum agendamento não executado encontrado.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Botão para voltar à página inicial -->
<a href="{{ route('home') }}" class="btn btn-secondary mt-3">Voltar para a Tela Inicial</a>
@endsection
