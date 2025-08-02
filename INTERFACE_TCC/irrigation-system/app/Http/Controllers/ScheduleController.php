<?php

// app/Http/Controllers/ScheduleController.php
// app/Http/Controllers/ScheduleController.php
// app/Http/Controllers/ScheduleController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ScheduleController extends Controller
{
    // Exibe a lista de agendamentos
    public function index()
    {
        $endpoint = 'https://rqqw3ppogh.execute-api.us-east-2.amazonaws.com/prod/schedules';
        $schedules = [];
        $error = null;

        $response = Http::get($endpoint);

        if ($response->successful()) {
            $data = $response->json();

            if (isset($data['body'])) {
                $schedules = json_decode($data['body'], true);

                if (!is_array($schedules)) {
                    $schedules = [];
                    $error = 'Erro ao decodificar os agendamentos. Formato inesperado.';
                }
            } else {
                $error = 'Resposta da API sem dados esperados.';
            }
        } else {
            $error = 'Erro ao obter os agendamentos. Tente novamente mais tarde.';
        }

        return view('schedules.index', compact('schedules', 'error'));
    }

    // Renderiza o formulário para criar um novo agendamento
    public function create()
    {
        return view('schedules.create');
    }

    // Processa o envio do formulário e cria um novo agendamento
// app/Http/Controllers/IrrigationScheduleController.php

// app/Http/Controllers/IrrigationScheduleController.php

// app/Http/Controllers/IrrigationScheduleController.php

// app/Http/Controllers/IrrigationScheduleController.php

// app/Http/Controllers/IrrigationScheduleController.php

public function store(Request $request)
{
    // Coleta o horário de início fornecido pelo usuário e define a data atual
    $startTime = $request->input('start_time');
    $currentDate = now()->format('Y-m-d'); // Obtém a data atual no formato YYYY-MM-DD
    $startDateTime = "{$currentDate}T{$startTime}:00Z"; // Combina a data atual com o horário fornecido

    $duration = $request->input('duration');
    $daysOfWeek = implode(',', $request->input('days_of_week', [])); // Converte checkboxes para string

    // Monta o payload exatamente como no Postman
    $payload = "device_id=ESP32&start_time={$startDateTime}&duration={$duration}&days_of_week={$daysOfWeek}";

    // Exibe o payload para garantir que ele está correto
    logger("Payload enviado: $payload");

    // Envia a requisição POST com o payload como texto plano
    $response = Http::withHeaders(['Content-Type' => 'text/plain'])
        ->send('POST', 'https://rqqw3ppogh.execute-api.us-east-2.amazonaws.com/prod/schedules', [
            'body' => $payload
        ]);

    // Verifica a resposta da API
    if ($response->successful()) {
        return redirect()->route('schedules.index')->with('success', 'Agendamento criado com sucesso!');
    } else {
        // Mostra a mensagem de erro da API para depuração
        $errorMessage = $response->body();
        return redirect()->route('schedules.index')->with('error', "Erro ao criar o agendamento: $errorMessage");
    }
}



    // Deleta um agendamento específico
    public function destroy($id)
    {
        // Endpoint para deletar o agendamento
        $endpoint = 'https://rqqw3ppogh.execute-api.us-east-2.amazonaws.com/prod/schedules';

        // Faz a requisição DELETE para deletar o agendamento específico
        $response = Http::delete($endpoint, [
            'schedule_id' => $id
        ]);

        // Verifica se a requisição foi bem-sucedida
        if ($response->successful()) {
            return redirect()->route('schedules.index')->with('success', 'Agendamento deletado com sucesso!');
        } else {
            return redirect()->route('schedules.index')->with('error', 'Erro ao deletar o agendamento. Tente novamente.');
        }
    }
}
