<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MissedSchedulesController extends Controller
{
    // Método para listar os agendamentos não executados
    public function index()
    {
        $response = Http::get('https://gu6rjw5kv0.execute-api.us-east-2.amazonaws.com/prod/GetMissedSchedules');

        if ($response->successful()) {
            $missedSchedules = $response->json();
        } else {
            $missedSchedules = [];
        }

        return view('missed_schedules', compact('missedSchedules'));
    }

    // Método para deletar um agendamento não executado
    public function destroy($id)
    {
        // Constrói a URL com o parâmetro schedule_id
        $url = 'https://gu6rjw5kv0.execute-api.us-east-2.amazonaws.com/prod/DeleteMissedSchedule?schedule_id=' . $id;
    
        // Envia a requisição DELETE para a URL completa
        $response = Http::delete($url);
    
        if ($response->successful()) {
            return redirect()->route('missed.schedules')->with('success', 'Registro excluído com sucesso!');
        } else {
            // Mostra a mensagem de erro para depuração
            $errorMessage = $response->body();
            return redirect()->route('missed.schedules')->with('error', "Erro ao excluir o registro: $errorMessage");
        }
    }
    
    
}
