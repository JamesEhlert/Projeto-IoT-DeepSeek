<!-- resources/views/schedules/create.blade.php -->
@extends('layouts.layout')

@section('content')
<h1>Criar Novo Agendamento</h1>
<form action="{{ route('schedules.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="start_time" class="form-label">Horário de Início (HH:MM)</label>
        <input type="time" class="form-control" id="start_time" name="start_time" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Dias da Semana</label>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="days_of_week[]" value="Monday" id="monday">
            <label class="form-check-label" for="monday">Segunda-feira</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="days_of_week[]" value="Tuesday" id="tuesday">
            <label class="form-check-label" for="tuesday">Terça-feira</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="days_of_week[]" value="Wednesday" id="wednesday">
            <label class="form-check-label" for="wednesday">Quarta-feira</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="days_of_week[]" value="Thursday" id="thursday">
            <label class="form-check-label" for="thursday">Quinta-feira</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="days_of_week[]" value="Friday" id="friday">
            <label class="form-check-label" for="friday">Sexta-feira</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="days_of_week[]" value="Saturday" id="saturday">
            <label class="form-check-label" for="saturday">Sábado</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="days_of_week[]" value="Sunday" id="sunday">
            <label class="form-check-label" for="sunday">Domingo</label>
        </div>
    </div>
    <div class="mb-3">
        <label for="duration" class="form-label">Duração (minutos)</label>
        <input type="number" class="form-control" id="duration" name="duration" required>
    </div>
    <button type="submit" class="btn btn-success">Salvar Agendamento</button>
    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
