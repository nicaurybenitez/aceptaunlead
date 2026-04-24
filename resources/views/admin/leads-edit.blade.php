@extends('layouts.app')

@section('title', 'Editar Lead')

@section('content')
<a href="{{ route('leads.show', $lead) }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver al Lead
</a>

<div class="page-header">
    <h1 class="page-title">Editar Lead</h1>
</div>

<div class="card" style="max-width: 800px;">
    <form method="POST" action="{{ route('admin.leads.update', $lead) }}">
        @csrf
        @method('PUT')

        <!-- Company Info -->
        <div class="form-section">
            <h2 class="form-section-title">Informacion de la Empresa</h2>

            <div class="form-group">
                <label class="form-label">Nombre de la Empresa *</label>
                <input type="text" name="company_name" value="{{ old('company_name', $lead->company_name) }}" required class="form-input">
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Industria</label>
                    <input type="text" name="industry" value="{{ old('industry', $lead->industry) }}" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="city" value="{{ old('city', $lead->city) }}" class="form-input">
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="form-section">
            <h2 class="form-section-title">Informacion de Contacto</h2>

            <div class="form-group">
                <label class="form-label">Nombre del Contacto *</label>
                <input type="text" name="contact_name" value="{{ old('contact_name', $lead->contact_name) }}" required class="form-input">
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Telefono</label>
                    <input type="tel" name="contact_phone" value="{{ old('contact_phone', $lead->contact_phone) }}" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $lead->contact_email) }}" class="form-input">
                </div>
            </div>
        </div>

        <!-- Lead Management -->
        <div class="form-section">
            <h2 class="form-section-title">Gestion del Lead</h2>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Estado *</label>
                    <select name="status" required class="form-select">
                        @foreach(\App\Enums\LeadStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ old('status', $lead->status->value) === $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Senior Asignado</label>
                    <select name="senior_id" class="form-select">
                        <option value="">Sin asignar</option>
                        @foreach($seniors as $senior)
                        <option value="{{ $senior->id }}" {{ old('senior_id', $lead->senior_id) == $senior->id ? 'selected' : '' }}>
                            {{ $senior->full_name }} ({{ $senior->role->label() }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Ticket Final (EUR)</label>
                <input type="number" name="final_ticket" value="{{ old('final_ticket', $lead->final_ticket) }}" step="0.01" min="0" class="form-input" placeholder="Valor de la venta">
                <p class="text-muted text-xs mt-2">Al establecer el ticket y cerrar el lead, se generaran automaticamente las comisiones.</p>
            </div>
        </div>

        <!-- Info -->
        <div class="form-section" style="border-bottom: none; padding-bottom: 0;">
            <h2 class="form-section-title">Informacion</h2>
            <div class="grid grid-2 text-sm">
                <div>
                    <span class="text-muted">Junior:</span>
                    <span style="color: var(--text-primary);">{{ $lead->junior->full_name ?? 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-muted">Creado:</span>
                    <span style="color: var(--text-primary);">{{ $lead->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ route('leads.show', $lead) }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>
    </form>
</div>
@endsection
