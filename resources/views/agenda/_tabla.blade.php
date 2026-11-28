<div class="table-responsive">
    <table class="table table-hover align-middle bg-white shadow-sm">
        <thead>
            <tr>
                @if ($mostrarFecha)
                    <th>Fecha</th>
                @endif
                <th>Hora</th>
                <th>Paciente</th>
                <th>DNI</th>
                <th>Servicio</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($citas as $cita)
                <tr>
                    @if ($mostrarFecha)
                        <td>{{ date('d/m/Y', strtotime($cita->fecha)) }}</td>
                    @endif
                    <td>{{ substr($cita->hora, 0, 5) }}</td>
                    <td>{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</td>
                    <td>{{ $cita->paciente->dni }}</td>
                    <td>{{ $cita->servicio->nombre }}</td>
                    <td>
                        @php
                            $colores = [
                                'Programada'  => 'primary',
                                'En atención' => 'warning',
                                'Atendida'    => 'success',
                                'Cancelada'   => 'secondary',
                            ];
                        @endphp
                        <span class="badge text-bg-{{ $colores[$cita->estado] }}">{{ $cita->estado }}</span>
                    </td>
                    <td>
                        @if ($cita->estado === 'Programada')
                            <form method="POST" action="{{ route('agenda.avanzar', $cita->id_cita) }}">
                                @csrf
                                <button class="btn btn-sm btn-primary">Iniciar atención</button>
                            </form>
                        @elseif ($cita->estado === 'En atención')
                            <a href="{{ route('evaluaciones.crear', $cita->id_cita) }}"
                               class="btn btn-sm btn-success">Registrar evaluación</a>
                        @elseif ($cita->estado === 'Atendida')
                            @if ($cita->pago)
                                <a href="{{ route('pagos.comprobante', $cita->id_cita) }}"
                                   class="btn btn-sm btn-outline-success">Comprobante</a>
                            @else
                                <a href="{{ route('pagos.crear', $cita->id_cita) }}"
                                   class="btn btn-sm btn-primary">Cobrar</a>
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
