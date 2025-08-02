<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class HumidityHistoryController extends Controller
{
    // Método para listar as leituras de umidade
    public function index(Request $request)
    {
        Log::info('HumidityHistoryController index method called.');

        // Recebe as datas de início e fim do intervalo selecionado pelo usuário
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Inicializa a variável readings como vazia
        $readings = [];

        // Se datas de início e fim forem informadas, converte para epoch time
        if ($startDate && $endDate) {
            try {
                // Converte as datas para o fuso horário de Brasília (America/Sao_Paulo)
                $startTimestamp = Carbon::createFromFormat('Y-m-d\TH:i', $startDate, 'America/Sao_Paulo')->timestamp;
                $endTimestamp = Carbon::createFromFormat('Y-m-d\TH:i', $endDate, 'America/Sao_Paulo')->timestamp;

                Log::info('Converted start and end times to epoch:', ['start_time' => $startTimestamp, 'end_time' => $endTimestamp]);

                $url = "https://ppc0r6nxvc.execute-api.us-east-2.amazonaws.com/prod/SensorData";
                $queryParams = http_build_query([
                    'start_time' => $startTimestamp,
                    'end_time' => $endTimestamp
                ]);

                $response = Http::get($url . '?' . $queryParams);

            } catch (\Exception $e) {
                Log::error('Error converting dates:', ['error' => $e->getMessage()]);
                return view('humidity_history', ['readings' => [], 'error' => 'Erro ao converter data e hora.']);
            }
        } else {
            // Caso contrário, faça a requisição sem os parâmetros para obter todos os registros
            $url = "https://ppc0r6nxvc.execute-api.us-east-2.amazonaws.com/prod/SensorData";
            $response = Http::get($url);
        }

        // Verifica se a resposta foi bem-sucedida
        if ($response->successful()) {
            Log::info('API Raw Response:', ['response' => $response->body()]);

            // Tenta decodificar o JSON corretamente
            $data = $response->json();

            // Se a resposta contém o campo 'body', precisa decodificá-lo novamente
            if (isset($data['body'])) {
                $decodedBody = json_decode($data['body'], true);
                if (is_array($decodedBody)) {
                    // Ordena os dados pelo campo 'timestamp' em ordem decrescente (mais recente primeiro)
                    usort($decodedBody, function ($a, $b) {
                        return $b['timestamp'] <=> $a['timestamp'];
                    });
                    $readings = $decodedBody;
                } else {
                    Log::error('Decoded body is not an array:', ['body' => $decodedBody]);
                }
            } else {
                Log::error('Response does not contain body field:', ['data' => $data]);
            }

        } else {
            Log::error('API Request failed:', ['status' => $response->status(), 'body' => $response->body()]);
        }

        // Retorna a view com o histórico de leituras
        return view('humidity_history', compact('readings'));
    }
}