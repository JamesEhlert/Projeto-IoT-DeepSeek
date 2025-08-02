<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DeviceConfigController extends Controller
{
    // Método para mostrar o formulário de configuração
    public function create()
    {
        return view('device_config');
    }

    // Método para salvar a configuração do dispositivo
    public function store(Request $request)
    {
        $description = $request->input('description');
        $maxHumidity = $request->input('max_humidity');

        // Monta o payload com a descrição e o valor máximo de umidade
        $payload = [
            'device_id' => 'ESP32',
            'max_humidity' => $maxHumidity,
            'description' => $description,
        ];

        // Envia a configuração para a API na URL correta com o payload em formato JSON
        $response = Http::withHeaders(['Content-Type' => 'application/json'])
                        ->post('https://5k47daf9e0.execute-api.us-east-2.amazonaws.com/prod/configurations', $payload);

        if ($response->successful()) {
            return redirect()->route('schedules.index')->with('success', 'Configuração salva com sucesso!');
        } else {
            $errorMessage = $response->body();
            return redirect()->route('device.config.create')->with('error', "Erro ao salvar configuração: $errorMessage");
        }
    }
}
