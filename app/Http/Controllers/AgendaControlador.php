<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;

class AgendaControlador extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('odontologo_id')) {
            return redirect()->route('login')
                ->withErrors(['correo' => 'Inicia sesión como odontólogo para ver la agenda.']);
        }

        // Con ?fecha=AAAA-MM-DD se muestra un solo día; sin fecha se muestran
        // todas las citas separadas en hoy, próximas y pasadas.
        $fecha = $request->query('fecha');
        if (!$fecha || date('Y-m-d', strtotime($fecha)) !== $fecha) {
            $fecha = null;
        }

        $hoy = date('Y-m-d');

        $base = Cita::with(['paciente', 'servicio', 'pago'])
            ->where('id_odontologo', session('odontologo_id'));

        if ($fecha) {
            return view('agenda.index', [
                'fecha'     => $fecha,
                'citas'     => (clone $base)->where('fecha', $fecha)->orderBy('hora')->get(),
                'hoyCitas'  => null,
                'proximas'  => null,
                'pasadas'   => null,
            ]);
        }

        return view('agenda.index', [
            'fecha'     => null,
            'citas'     => null,
            'hoyCitas'  => (clone $base)->where('fecha', $hoy)->orderBy('hora')->get(),
            'proximas'  => (clone $base)->where('fecha', '>', $hoy)->orderBy('fecha')->orderBy('hora')->get(),
            'pasadas'   => (clone $base)->where('fecha', '<', $hoy)->orderByDesc('fecha')->orderByDesc('hora')->get(),
        ]);
    }
    public function avanzar($id)
    {
        if (!session()->has('odontologo_id')) {
            return redirect()->route('login');
        }

        $cita = Cita::where('id_cita', $id)
            ->where('id_odontologo', session('odontologo_id'))
            ->firstOrFail();

        $siguiente = [
            'Programada' => 'En atención',
        ];

        if (!isset($siguiente[$cita->estado])) {
            return back()->withErrors(['estado' => 'Esta cita no se puede iniciar desde aquí.']);
        }

        $cita->update(['estado' => $siguiente[$cita->estado]]);

        return back()->with('exito', 'La cita de las ' . substr($cita->hora, 0, 5) . ' ahora está: ' . $cita->estado . '.');
    }
}