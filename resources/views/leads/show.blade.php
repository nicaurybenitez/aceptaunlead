@extends('layouts.app')

@section('title', $lead->company_name)

@php
    $commissionSettings = \App\Models\CommissionSetting::current();
    $isAdmin = auth()->user()->isAdmin();
    $isJunior = auth()->user()->isJunior();
    $isSenior = auth()->user()->isSenior();
    $currentUserId = auth()->id();

    // Senior que ha aceptado el lead (es el owner)
    $seniorOwnsLead = $isSenior && $lead->senior_id === $currentUserId;

    // Senior que aun no ha aceptado (solo puede ver info limitada)
    $seniorPreview = $isSenior && !$seniorOwnsLead;

    // Puede ver datos sensibles (telefono, email, etc)
    $canViewSensitiveData = $isAdmin || $isJunior || $seniorOwnsLead;

    // Puede escribir notas
    $canWriteNotes = $isAdmin || $isJunior || $seniorOwnsLead;

    // Puede ver documentos
    $canViewDocuments = $isAdmin || $isJunior || $seniorOwnsLead;

    // Senior puede ver el ticket al 80% para decidir si aceptar
    $seniorTicketPreview = $lead->final_ticket ? $lead->final_ticket * 0.8 : null;
@endphp

@section('content')
<a href="{{ route('leads.index') }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver a Leads
</a>

@if($seniorPreview)
<div class="alert alert-info mb-4" style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
    <div class="flex items-center gap-3">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
        </svg>
        <div>
            <div class="font-semibold" style="color: #60a5fa;">Vista previa del Lead</div>
            <div class="text-sm text-muted">Acepta el lead para ver todos los datos de contacto, documentos y poder escribir notas.</div>
        </div>
    </div>
</div>
@endif

<div class="grid grid-cols-3 gap-6">
    <!-- Main Info -->
    <div style="grid-column: span 2;" class="space-y-6">
        <!-- Lead Details -->
        <div class="card">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-2xl font-bold" style="color: var(--text-primary);">{{ $lead->company_name }}</h1>
                    @if($canViewSensitiveData)
                    <p class="text-muted">{{ $lead->contact_name }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <x-status-badge :status="$lead->status" />
                    @if($isAdmin)
                    <a href="{{ route('admin.leads.edit', $lead) }}" class="btn btn-sm btn-secondary">Editar</a>
                    @endif
                </div>
            </div>

            <div class="grid grid-2 gap-4" style="font-size: 0.9rem;">
                @if($lead->industry)
                <div>
                    <span class="text-muted">Industria:</span>
                    <span style="color: var(--text-primary);">{{ $lead->industry }}</span>
                </div>
                @endif
                @if($lead->city)
                <div>
                    <span class="text-muted">Ciudad:</span>
                    <span style="color: var(--text-primary);">{{ $lead->city }}</span>
                </div>
                @endif

                {{-- Datos sensibles solo para usuarios autorizados --}}
                @if($canViewSensitiveData)
                    @if($lead->contact_phone)
                    <div>
                        <span class="text-muted">Telefono:</span>
                        <a href="tel:{{ $lead->contact_phone }}" class="text-amber">{{ $lead->contact_phone }}</a>
                    </div>
                    @endif
                    @if($lead->contact_email)
                    <div>
                        <span class="text-muted">Email:</span>
                        <a href="mailto:{{ $lead->contact_email }}" class="text-amber">{{ $lead->contact_email }}</a>
                    </div>
                    @endif
                @endif

                {{-- Ticket: cada rol ve su porcentaje de comision --}}
                @if($lead->final_ticket)
                    @if($isAdmin)
                    <div>
                        <span class="text-muted">Ticket final:</span>
                        <span class="text-amber font-semibold">{{ number_format($lead->final_ticket, 2) }} EUR</span>
                    </div>
                    @elseif($isSenior)
                    <div>
                        <span class="text-muted">Tu comision (80%):</span>
                        <span class="text-amber font-semibold">{{ number_format($lead->final_ticket * 0.8, 2) }} EUR</span>
                    </div>
                    @elseif($isJunior)
                    <div>
                        <span class="text-muted">Tu comision (20%):</span>
                        <span class="text-amber font-semibold">{{ number_format($lead->final_ticket * 0.2, 2) }} EUR</span>
                    </div>
                    @endif
                @endif

                <div>
                    <span class="text-muted">Creado:</span>
                    <span style="color: var(--text-primary);">{{ $lead->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <!-- Appointment Info - Visible para todos -->
            @if($lead->appointment_date)
            <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-primary);">
                <div class="flex items-center gap-3 p-3" style="background: rgba(251, 191, 36, 0.1); border-radius: 8px; border: 1px solid rgba(251, 191, 36, 0.3);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--amber-400)" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <div>
                        <div class="font-semibold" style="color: var(--amber-400);">Cita Programada</div>
                        <div style="color: var(--text-primary);">
                            {{ \Carbon\Carbon::parse($lead->appointment_date)->format('d/m/Y') }} a las {{ $lead->appointment_time }}
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-2 gap-4 mt-4 pt-4" style="border-top: 1px solid var(--border-primary); font-size: 0.9rem;">
                <div>
                    <span class="text-muted">Creado por:</span>
                    <span style="color: var(--text-primary);">{{ $lead->junior->full_name ?? 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-muted">Senior asignado:</span>
                    <span style="color: var(--text-primary);">{{ $lead->senior->full_name ?? 'Sin asignar' }}</span>
                </div>
            </div>

            <!-- Actions -->
            @if($isSenior || $isAdmin)
            <div class="mt-6 pt-4" style="border-top: 1px solid var(--border-primary);">
                <div class="flex flex-wrap gap-3">
                    @if($lead->isAvailable() && ($isSenior || $isAdmin))
                    <form action="{{ route('leads.accept', $lead) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Aceptar Lead</button>
                    </form>
                    @endif

                    @if($lead->senior_id === $currentUserId || $isAdmin)
                        @if(!$lead->isAvailable() && $lead->status->value !== 'activado')
                        <form action="{{ route('leads.cancel', $lead) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning" onclick="return confirm('¿Devolver este lead a la cola?')">
                                Devolver a Cola
                            </button>
                        </form>
                        @endif

                        @php
                            $closerStatuses = ['propuesta_presentada', 'documentacion_pendiente', 'aceptado', 'en_tramite', 'perdido'];
                        @endphp

                        @if($lead->status->value !== 'activado' && $lead->status->value !== 'perdido' && $lead->status->value !== 'incidencia')
                        <form action="{{ route('leads.updateStatus', $lead) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select" style="width: auto;">
                                @foreach(\App\Enums\LeadStatus::cases() as $status)
                                    @if($isAdmin)
                                        @if($status->value !== 'disponible')
                                        <option value="{{ $status->value }}" {{ $lead->status === $status ? 'selected' : '' }}>
                                            {{ $status->label() }}
                                        </option>
                                        @endif
                                    @elseif($isSenior)
                                        @if(in_array($status->value, $closerStatuses))
                                        <option value="{{ $status->value }}" {{ $lead->status === $status ? 'selected' : '' }}>
                                            {{ $status->label() }}
                                        </option>
                                        @endif
                                    @endif
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-secondary">Cambiar Estado</button>
                        </form>

                        @if($isAdmin)
                        <button type="button" class="btn btn-success" onclick="document.getElementById('closeModal').style.display='flex'">
                            Activar
                        </button>
                        @endif
                        @endif
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Notes Section - con control de escritura -->
        @include('leads.partials.notes', ['canWriteNotes' => $canWriteNotes, 'seniorPreview' => $seniorPreview])

        <!-- Documents Section - solo para usuarios autorizados -->
        @if($canViewDocuments)
            @include('leads.partials.documents')
        @else
            <div class="card" style="opacity: 0.6;">
                <div class="card-header">
                    <h2 class="card-title">Documentos</h2>
                </div>
                <div class="text-center py-6 text-muted">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 1rem;">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <p>Acepta el lead para ver los documentos</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">

        <!-- Mi Comision - Solo cuando esta cerrado -->
        @if($lead->status->value === 'activado' && $lead->final_ticket)
            @php
                $ticketFinal = $lead->final_ticket;

                // Obtener comisiones reales de la base de datos
                $myCommissions = \App\Models\Commission::where('lead_id', $lead->id)
                    ->where('user_id', $currentUserId)
                    ->whereIn('type', ['lead_closed_junior', 'lead_closed_senior'])
                    ->get();

                $myPendingTotal = $myCommissions->where('status', 'pending')->sum('amount');
                $myPaidTotal = $myCommissions->where('status', 'paid')->sum('amount');
                $myTotal = $myPendingTotal + $myPaidTotal;

                $myPercentage = 0;
                if ($isJunior && $lead->junior_id === $currentUserId) {
                    $myPercentage = $commissionSettings->junior_percentage;
                } elseif ($isSenior && $lead->senior_id === $currentUserId) {
                    $myPercentage = $commissionSettings->senior_percentage;
                }
            @endphp

            @if($myTotal > 0)
            <div class="card" style="border-color: rgba(16, 185, 129, 0.3);">
                <div class="card-header" style="border-bottom-color: rgba(16, 185, 129, 0.2);">
                    <h2 class="card-title" style="color: var(--green-400);">Tu Comision Ganada</h2>
                </div>
                <div class="text-center py-4">
                    <div class="stat-value" style="font-size: 2rem; color: var(--green-400);">{{ number_format($myTotal, 2) }} EUR</div>
                    <div class="text-muted text-sm mt-2">{{ number_format($myPercentage, 0) }}% del cierre</div>
                </div>

                {{-- Desglose por estado --}}
                <div style="border-top: 1px solid var(--border-primary); padding-top: 1rem;">
                    @if($myPendingTotal > 0)
                    <div class="flex justify-between items-center mb-2" style="padding: 0.5rem 0.75rem; background: rgba(251, 191, 36, 0.1); border-radius: 6px;">
                        <div class="flex items-center gap-2">
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--amber-400);"></span>
                            <span class="text-sm">Por Cobrar</span>
                        </div>
                        <span class="font-semibold" style="color: var(--amber-400);">{{ number_format($myPendingTotal, 2) }} EUR</span>
                    </div>
                    @endif
                    @if($myPaidTotal > 0)
                    <div class="flex justify-between items-center" style="padding: 0.5rem 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 6px;">
                        <div class="flex items-center gap-2">
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--green-400);"></span>
                            <span class="text-sm">Cobrado</span>
                        </div>
                        <span class="font-semibold" style="color: var(--green-400);">{{ number_format($myPaidTotal, 2) }} EUR</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Admin ve todas las comisiones -->
            @if($isAdmin)
            @php
                // Obtener todas las comisiones del lead
                $allCommissions = \App\Models\Commission::where('lead_id', $lead->id)
                    ->whereIn('type', ['lead_closed_junior', 'lead_closed_senior'])
                    ->get();

                $juniorComm = $allCommissions->where('type', 'lead_closed_junior')->first();
                $seniorComm = $allCommissions->where('type', 'lead_closed_senior')->first();
            @endphp
            <div class="card" style="border-color: rgba(251, 191, 36, 0.3);">
                <div class="card-header" style="border-bottom-color: rgba(251, 191, 36, 0.2);">
                    <h2 class="card-title" style="color: var(--amber-400);">Resumen Venta</h2>
                </div>
                <div class="text-center py-4">
                    <div class="stat-value" style="font-size: 2rem;">{{ number_format($lead->final_ticket, 2) }} EUR</div>
                    <div class="text-muted text-sm">Ticket Final</div>
                </div>
                <div style="border-top: 1px solid var(--border-primary); padding-top: 1rem;">
                    <div class="text-sm text-muted mb-3">Comisiones Generadas:</div>

                    @if($juniorComm)
                    <div style="padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 8px; margin-bottom: 0.5rem;">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-muted text-sm">{{ $lead->junior->full_name ?? 'Junior' }}</span>
                                <span class="text-xs text-muted">({{ number_format($commissionSettings->junior_percentage, 0) }}%)</span>
                            </div>
                            <div class="text-right">
                                <span class="font-semibold" style="color: var(--green-400);">{{ number_format($juniorComm->amount, 2) }} EUR</span>
                                <span class="commission-status-badge {{ $juniorComm->status }}">
                                    {{ $juniorComm->status === 'pending' ? 'Por Cobrar' : 'Pagado' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($seniorComm)
                    <div style="padding: 0.75rem; background: rgba(59, 130, 246, 0.1); border-radius: 8px;">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-muted text-sm">{{ $lead->senior->full_name ?? 'Senior' }}</span>
                                <span class="text-xs text-muted">({{ number_format($commissionSettings->senior_percentage, 0) }}%)</span>
                            </div>
                            <div class="text-right">
                                <span class="font-semibold" style="color: #60a5fa;">{{ number_format($seniorComm->amount, 2) }} EUR</span>
                                <span class="commission-status-badge {{ $seniorComm->status }}">
                                    {{ $seniorComm->status === 'pending' ? 'Por Cobrar' : 'Pagado' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        @endif

        <!-- Events Timeline -->
        @include('leads.partials.events')
    </div>
</div>

<!-- Modal Activar -->
@if(($isSenior && $lead->senior_id === $currentUserId) || $isAdmin)
<div id="closeModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 450px; width: 90%; margin: 2rem;">
        <div class="card-header">
            <h2 class="card-title">Activar</h2>
            <button type="button" onclick="document.getElementById('closeModal').style.display='none'" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem;">&times;</button>
        </div>

        <form action="{{ route('leads.updateStatus', $lead) }}" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="activado">

            <div class="form-group">
                <label class="form-label">Ticket Final (EUR) *</label>
                <input type="number" name="final_ticket" step="0.01" min="0" required class="form-input" placeholder="Ej: 1500.00" value="{{ $lead->final_ticket }}">
                <p class="text-muted text-xs mt-2">El importe total de la venta cerrada</p>
            </div>

            <div style="background: rgba(251, 191, 36, 0.1); border: 1px solid rgba(251, 191, 36, 0.3); border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
                <div class="text-sm font-semibold mb-2" style="color: var(--amber-400);">Comisiones a generar:</div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-muted">Junior ({{ number_format($commissionSettings->junior_percentage, 0) }}%):</span>
                    <span style="color: var(--green-400);" id="juniorCommPreview">0.00 EUR</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-muted">Senior ({{ number_format($commissionSettings->senior_percentage, 0) }}%):</span>
                    <span style="color: #60a5fa;" id="seniorCommPreview">0.00 EUR</span>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('closeModal').style.display='none'">Cancelar</button>
                <button type="submit" class="btn btn-success">Confirmar Activacion</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelector('input[name="final_ticket"]').addEventListener('input', function() {
    const ticket = parseFloat(this.value) || 0;
    const juniorPct = {{ $commissionSettings->junior_percentage }};
    const seniorPct = {{ $commissionSettings->senior_percentage }};
    document.getElementById('juniorCommPreview').textContent = (ticket * juniorPct / 100).toFixed(2) + ' EUR';
    document.getElementById('seniorCommPreview').textContent = (ticket * seniorPct / 100).toFixed(2) + ' EUR';
});
</script>
@endif

<style>
.grid-cols-3 {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.5rem;
}
.space-y-6 > * + * {
    margin-top: 1.5rem;
}
@media (max-width: 1024px) {
    .grid-cols-3 {
        grid-template-columns: 1fr;
    }
    .grid-cols-3 > div:first-child {
        grid-column: span 1 !important;
    }
}
.commission-status-badge {
    display: inline-block;
    font-size: 0.65rem;
    font-weight: 600;
    padding: 0.15rem 0.5rem;
    border-radius: 4px;
    margin-left: 0.5rem;
    text-transform: uppercase;
}
.commission-status-badge.pending {
    background: rgba(251, 191, 36, 0.2);
    color: var(--amber-400);
}
.commission-status-badge.paid {
    background: rgba(16, 185, 129, 0.2);
    color: var(--green-400);
}
</style>
@endsection
