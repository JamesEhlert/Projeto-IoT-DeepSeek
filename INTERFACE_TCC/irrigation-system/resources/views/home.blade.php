<!-- resources/views/home.blade.php -->
@extends('layouts.layout')

@section('content')
<div class="text-center mt-5">
    <h2>Bem-vindo ao Sistema de Irrigação Inteligente</h2>
    <div class="d-grid gap-3 col-6 mx-auto mt-4"> <!-- Ajusta o layout dos botões para um grid com espaçamento -->
        <a href="{{ route('device.config.create') }}" class="btn btn-primary btn-lg mb-3">Configurações do Dispositivo</a>
        <a href="{{ route('schedules.create') }}" class="btn btn-secondary btn-lg mb-3">Criar Agendamento</a>
        <a href="{{ route('schedules.index') }}" class="btn btn-success btn-lg mb-3">Listar Agendamentos</a>
        <a href="{{ route('missed.schedules') }}" class="btn btn-warning btn-lg mb-3">Agendamentos Não Executados</a>
        <a href="{{ route('humidity.history') }}" class="btn btn-info btn-lg mb-3">Histórico de Umidade</a>
    </div>
</div>
@endsection
