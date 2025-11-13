<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{

    public function index() {
        $data = Appointment::all();
        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        // 1. Validação dos dados
        $validatedData = $request->validate([
            'service_id' => 'required|exists:services,id',
            'barber_id' => [
                'required',
                'exists:users,id',
                Rule::exists('users', 'id')->where('role', 'barber'),
            ],
            'start_time' => 'required|date_format:Y-m-d H:i:s|after_or_equal:now',
        ]);

        // 2. Buscar o serviço e formatar a data
        $service = Service::find($validatedData['service_id']);
        $startTime = Carbon::parse($validatedData['start_time']);

        // 3. VERIFICAÇÃO DE CONFLITO
        $conflictingAppointment = Appointment::where('barber_id', $validatedData['barber_id'])
            ->where('start_time', $startTime) // Checa se já existe um agendamento EXATAMENTE neste horário
            ->where('status', 'scheduled')
            ->exists();

        if ($conflictingAppointment) {
            return response()->json(['message' => 'Este horário exato já foi agendado para o barbeiro selecionado.'], 409); // 409 Conflict
        }

        // 4. Criar o agendamento
        $appointment = Appointment::create([
            'user_id' => $request->user()->id,
            'barber_id' => $validatedData['barber_id'],
            'service_id' => $service->id,
            'start_time' => $startTime,
            'price' => $service->price,
            'status' => 'scheduled',
        ]);

        $appointment->load(['user', 'barber', 'service']);

        return response()->json($appointment, 201);
    }
}
