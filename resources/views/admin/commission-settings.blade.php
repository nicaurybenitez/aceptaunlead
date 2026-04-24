@extends('layouts.app')

@section('title', 'Configuracion de Comisiones')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver al Dashboard
</a>

<div class="page-header">
    <h1 class="page-title">Configuracion de Comisiones</h1>
</div>

<div class="grid grid-2">
    <!-- Junior Commissions -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Comisiones Junior</h2>
            <span class="badge badge-disponible">Captacion</span>
        </div>
        <form action="{{ route('admin.commission-settings.update') }}" method="POST">
            @csrf
            <input type="hidden" name="senior_per_accepted" value="{{ $settings->senior_per_accepted }}">
            <input type="hidden" name="senior_per_closed" value="{{ $settings->senior_per_closed }}">
            <input type="hidden" name="senior_percentage" value="{{ $settings->senior_percentage }}">

            <div class="form-group">
                <label class="form-label">Por Lead Creado (EUR)</label>
                <input type="number" name="junior_per_lead" value="{{ $settings->junior_per_lead }}" step="0.01" min="0" class="form-input">
                <p class="text-muted text-sm mt-2">Se genera cuando el junior crea un nuevo lead</p>
            </div>

            <div class="form-group">
                <label class="form-label">Por Lead Cerrado (EUR)</label>
                <input type="number" name="junior_per_closed" value="{{ $settings->junior_per_closed }}" step="0.01" min="0" class="form-input">
                <p class="text-muted text-sm mt-2">Se genera cuando un lead creado por el junior se cierra exitosamente</p>
            </div>

            <div class="form-group">
                <label class="form-label">Porcentaje del Ticket (%)</label>
                <input type="number" name="junior_percentage" value="{{ $settings->junior_percentage }}" step="0.01" min="0" max="100" class="form-input">
                <p class="text-muted text-sm mt-2">Porcentaje adicional sobre el ticket estimado al cerrar</p>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </form>
    </div>

    <!-- Senior Commissions -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Comisiones Senior</h2>
            <span class="badge badge-asignado">Cierre</span>
        </div>
        <form action="{{ route('admin.commission-settings.update') }}" method="POST">
            @csrf
            <input type="hidden" name="junior_per_lead" value="{{ $settings->junior_per_lead }}">
            <input type="hidden" name="junior_per_closed" value="{{ $settings->junior_per_closed }}">
            <input type="hidden" name="junior_percentage" value="{{ $settings->junior_percentage }}">

            <div class="form-group">
                <label class="form-label">Por Lead Aceptado (EUR)</label>
                <input type="number" name="senior_per_accepted" value="{{ $settings->senior_per_accepted }}" step="0.01" min="0" class="form-input">
                <p class="text-muted text-sm mt-2">Se genera cuando el senior acepta un lead de la cola</p>
            </div>

            <div class="form-group">
                <label class="form-label">Por Lead Cerrado (EUR)</label>
                <input type="number" name="senior_per_closed" value="{{ $settings->senior_per_closed }}" step="0.01" min="0" class="form-input">
                <p class="text-muted text-sm mt-2">Se genera cuando el senior cierra exitosamente un lead</p>
            </div>

            <div class="form-group">
                <label class="form-label">Porcentaje del Ticket (%)</label>
                <input type="number" name="senior_percentage" value="{{ $settings->senior_percentage }}" step="0.01" min="0" max="100" class="form-input">
                <p class="text-muted text-sm mt-2">Porcentaje adicional sobre el ticket estimado al cerrar</p>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </form>
    </div>
</div>

<!-- Example Calculation -->
<div class="card mt-6">
    <div class="card-header">
        <h2 class="card-title">Ejemplo de Calculo</h2>
    </div>
    <div class="text-muted">
        <p class="mb-4">Para un lead con ticket estimado de <strong class="text-amber">1.000 EUR</strong>:</p>

        <div class="grid grid-2">
            <div>
                <h4 class="font-semibold text-white mb-2">Junior gana:</h4>
                <ul style="list-style: disc; padding-left: 1.5rem;">
                    <li>Al crear: <strong class="text-amber">{{ number_format($settings->junior_per_lead, 2) }} EUR</strong></li>
                    <li>Al cerrar: <strong class="text-amber">{{ number_format($settings->junior_per_closed + (1000 * $settings->junior_percentage / 100), 2) }} EUR</strong>
                        ({{ $settings->junior_per_closed }} + {{ $settings->junior_percentage }}% de 1000)
                    </li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-2">Senior gana:</h4>
                <ul style="list-style: disc; padding-left: 1.5rem;">
                    <li>Al aceptar: <strong class="text-amber">{{ number_format($settings->senior_per_accepted, 2) }} EUR</strong></li>
                    <li>Al cerrar: <strong class="text-amber">{{ number_format($settings->senior_per_closed + (1000 * $settings->senior_percentage / 100), 2) }} EUR</strong>
                        ({{ $settings->senior_per_closed }} + {{ $settings->senior_percentage }}% de 1000)
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
