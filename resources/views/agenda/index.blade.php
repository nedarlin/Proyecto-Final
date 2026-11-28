@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="text-center mb-1">Agenda del día</h2>
    <p class="text-center text-muted mb-4">{{ session('odontologo_nombre') }}</p>

    @if (session('exito'))
        <div class="alert alert-success">{{ session('exito') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('agenda') }}" class="card card-body shadow-sm mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" value="{{ $fecha ?? date('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="col-6 col-md-2 d-grid">
                <button class="btn btn-outline-primary">Ver agenda</button>
            </div>
            <div class="col-6 col-md-2 d-grid">
                <a href="{{ route('agenda', ['fecha' => date('Y-m-d')]) }}" class="btn btn-outline-secondary">Hoy</a>
            </div>
            <div class="col-6 col-md-2 d-grid">
                <a href="{{ route('agenda') }}" class="btn btn-outline-secondary">Todas</a>
            </div>
            <div class="col-6 col-md-2 d-grid">
                <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                    <i class="bi bi-arrow-clockwise"></i> Actualizar
                </button>
            </div>
        </div>
    </form>

    @if ($fecha)
        <h5 class="mb-3">Citas del {{ date('d/m/Y', strtotime($fecha)) }}</h5>

        @if ($citas->isEmpty())
            <div class="alert alert-info">No tienes citas para esta fecha.</div>
        @else
            @include('agenda._tabla', ['citas' => $citas, 'mostrarFecha' => false])
        @endif
    @else
        <h5 class="mb-3">Hoy · {{ date('d/m/Y') }}</h5>
        @if ($hoyCitas->isEmpty())
            <div class="alert alert-info">No tienes citas para hoy.</div>
        @else
            @include('agenda._tabla', ['citas' => $hoyCitas, 'mostrarFecha' => false])
        @endif

        <h5 class="mb-3 mt-4">Próximas citas</h5>
        @if ($proximas->isEmpty())
            <div class="alert alert-info">No tienes citas futuras.</div>
        @else
            @include('agenda._tabla', ['citas' => $proximas, 'mostrarFecha' => true])
        @endif

        <h5 class="mb-3 mt-4">Citas pasadas</h5>
        @if ($pasadas->isEmpty())
            <div class="alert alert-info">No tienes citas pasadas.</div>
        @else
            @include('agenda._tabla', ['citas' => $pasadas, 'mostrarFecha' => true])
        @endif
    @endif
</div>
@endsection