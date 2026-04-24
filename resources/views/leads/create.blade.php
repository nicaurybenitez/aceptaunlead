@extends('layouts.app')

@section('title', 'Crear Lead')

@section('content')
<a href="{{ route('leads.index') }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver a Leads
</a>

<div class="page-header">
    <h1 class="page-title">Crear Nuevo Lead</h1>
</div>

<div class="card" style="max-width: 800px;">
    <form method="POST" action="{{ route('leads.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Company Info -->
        <div class="form-section">
            <h2 class="form-section-title">Informacion de la Empresa</h2>

            <div class="form-group">
                <label class="form-label">Nombre de la Empresa *</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" required class="form-input" placeholder="Nombre de la empresa">
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Industria</label>
                    <input type="text" name="industry" value="{{ old('industry') }}" class="form-input" placeholder="Sector o industria">
                </div>
                <div class="form-group">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="form-input" placeholder="Ciudad">
                </div>
            </div>

        </div>

        <!-- Contact Info -->
        <div class="form-section">
            <h2 class="form-section-title">Informacion de Contacto</h2>

            <div class="form-group">
                <label class="form-label">Nombre del Contacto *</label>
                <input type="text" name="contact_name" value="{{ old('contact_name') }}" required class="form-input" placeholder="Nombre completo">
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Telefono</label>
                    <input type="tel" name="contact_phone" value="{{ old('contact_phone') }}" class="form-input" placeholder="+34 600 000 000">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email') }}" class="form-input" placeholder="contacto@empresa.com">
                </div>
            </div>
        </div>

        <!-- Appointment Info -->
        <div class="form-section">
            <h2 class="form-section-title">Cita con Senior</h2>
            <p class="text-muted text-sm mb-4">Programa la reunion entre el Senior y la empresa</p>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Fecha de la Cita *</label>
                    <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" required class="form-input" min="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Hora de la Cita *</label>
                    <input type="time" name="appointment_time" value="{{ old('appointment_time') }}" required class="form-input">
                </div>
            </div>
        </div>

        <!-- Initial Note -->
        <div class="form-section">
            <h2 class="form-section-title">Nota Inicial</h2>
            <div class="form-group">
                <label class="form-label">Descripcion o notas sobre el lead</label>
                <textarea name="initial_note" rows="4" class="form-input" placeholder="Describe el contexto del lead, como se obtuvo, necesidades del cliente, etc.">{{ old('initial_note') }}</textarea>
            </div>
        </div>

        <!-- Factura -->
        <div class="form-section" style="border-bottom: none; padding-bottom: 0;">
            <h2 class="form-section-title">Factura de Luz/Gas</h2>
            <p class="text-muted text-sm mb-4">Sube la factura del cliente para que Admin pueda preparar la comparativa</p>
            <div class="form-group">
                <label class="form-label">Adjuntar factura (opcional)</label>
                <input type="file" name="factura" class="form-input file-input">
                <p class="text-muted text-xs mt-2">Maximo 10MB. Solo administradores podran descargar este archivo.</p>
            </div>
        </div>

        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ route('leads.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Crear Lead</button>
        </div>
    </form>
</div>
@endsection
