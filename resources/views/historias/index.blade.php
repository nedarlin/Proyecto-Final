@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="text-center mb-4">Historias clínicas</h2>

    <form method="GET" action="{{ route('historias.index') }}" class="card card-body shadow-sm mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-9">
                <label class="form-label">Buscar paciente por DNI o nombre</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control" required>
            </div>
            <div class="col-12 col-md-3 d-grid">
                <button class="btn btn-primary">Buscar</button>
            </div>
        </div>
    </form>

    @if ($pacientes !== null)
        @if ($pacientes->isEmpty())
            <div class="alert alert-info">No se encontraron pacientes. Intenta con otra búsqueda.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle bg-white shadow-sm">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>DNI</th>
                            <th>N.° HC</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pacientes as $paciente)
                            <tr>
                                <td>{{ $paciente->nombres }} {{ $paciente->apellidos }}</td>
                                <td>{{ $paciente->dni }}</td>
                                <td>{{ $paciente->historiaClinica->numero_hc }}</td>
                                <td>
                                    <a href="{{ route('historias.ver', $paciente->historiaClinica->id_historia) }}"
                                       class="btn btn-sm btn-outline-primary">Ver historia</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    <h5 class="mb-3 mt-4">Historial de citas atendidas</h5>

    @if ($historial->isEmpty())
        <div class="alert alert-info">Aún no hay citas atendidas.</div>
    @else
        @php
            $hoy    = date('Y-m-d');
            $ayer   = date('Y-m-d', strtotime('-1 day'));
            $manana = date('Y-m-d', strtotime('+1 day'));
        @endphp

        @foreach ($historial->getCollection()->groupBy('fecha') as $dia => $citasDelDia)
            @php
                $nombreDia = \Carbon\Carbon::parse($dia)->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY');
                $etiqueta = match ($dia) {
                    $hoy    => 'Hoy',
                    $ayer   => 'Ayer',
                    $manana => 'Mañana',
                    default => ucfirst($nombreDia),
                };
            @endphp
            <p class="fw-semibold mb-2 mt-3">
                {{ $etiqueta }}
                @if (in_array($dia, [$hoy, $ayer, $manana], true))
                    <span class="text-muted fw-normal">· {{ date('d/m/Y', strtotime($dia)) }}</span>
                @endif
            </p>
            <div class="card shadow-sm">
                <ul class="list-group list-group-flush">
                    @foreach ($citasDelDia as $cita)
                        <li class="list-group-item d-flex flex-wrap align-items-center gap-3">
                            <span class="text-muted" style="min-width: 3.5rem;">{{ substr($cita->hora, 0, 5) }}</span>
                            <div class="flex-grow-1">
                                <div>
                                    <strong>{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</strong>
                                    · {{ $cita->servicio->nombre }}
                                </div>
                                <small class="text-muted">
                                    {{ $cita->odontologo->nombres }}
                                    @if ($cita->paciente->historiaClinica)
                                        · {{ $cita->paciente->historiaClinica->numero_hc }}
                                    @endif
                                </small>
                            </div>
                            @if ($cita->paciente->historiaClinica)
                                <a href="{{ route('historias.ver', $cita->paciente->historiaClinica->id_historia) }}"
                                   class="btn btn-sm btn-outline-primary">Ver historia</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        <div class="mt-4">
            {{ $historial->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection