@props(['lead'])

@php
    $isAdmin = auth()->user()->isAdmin();
    $isSenior = auth()->user()->isSenior();
    $isJunior = auth()->user()->isJunior();
    $currentUserId = auth()->id();
    $seniorOwnsLead = $isSenior && $lead->senior_id === $currentUserId;
    $seniorPreview = $isSenior && !$seniorOwnsLead && $lead->isAvailable();
    $canViewDetails = $isAdmin || $isJunior || $seniorOwnsLead;

    $ticketDisplay = null;
    $ticketLabel = 'Ticket Final:';
    $commissionStatus = null;
    $showTicketHighlight = false;

    if ($lead->final_ticket) {
        if ($isAdmin) {
            $ticketDisplay = $lead->final_ticket;
            $ticketLabel = 'Ticket Final:';
            $showTicketHighlight = true;
        } elseif ($lead->status->value === 'activado') {
            if ($isSenior && $lead->senior_id === $currentUserId) {
                $myCommission = \App\Models\Commission::where('lead_id', $lead->id)
                    ->where('user_id', $currentUserId)
                    ->where('type', 'lead_closed_senior')
                    ->first();
                if ($myCommission) {
                    $ticketDisplay = $myCommission->amount;
                    $commissionStatus = $myCommission->status;
                } else {
                    $ticketDisplay = $lead->final_ticket * 0.8;
                }
                $ticketLabel = 'Tu comision (80%):';
            } elseif ($isJunior && $lead->junior_id === $currentUserId) {
                $myCommission = \App\Models\Commission::where('lead_id', $lead->id)
                    ->where('user_id', $currentUserId)
                    ->where('type', 'lead_closed_junior')
                    ->first();
                if ($myCommission) {
                    $ticketDisplay = $myCommission->amount;
                    $commissionStatus = $myCommission->status;
                } else {
                    $ticketDisplay = $lead->final_ticket * 0.2;
                }
                $ticketLabel = 'Tu comision (20%):';
            }
        }
    }

    $estimatedTicket = $lead->estimated_ticket ?? null;
@endphp

<div class="card lead-card">
    <div class="flex justify-between items-start mb-3">
        <div>
            <h3 class="font-semibold" style="color: var(--text-primary); font-size: 1.1rem;">
                <a href="{{ route('leads.show', $lead) }}" class="lead-card-link">
                    {{ $lead->company_name }}
                </a>
            </h3>
            @if($canViewDetails)
            <p class="text-muted text-sm">{{ $lead->contact_name }}</p>
            @endif
        </div>
        <span class="lead-card-status badge-{{ $lead->status->value }}">{{ $lead->status->label() }}</span>
    </div>

    @if($ticketDisplay && $showTicketHighlight)
    <div class="ticket-highlight">
        <span class="ticket-highlight-label">{{ $ticketLabel }}</span>
        <span class="ticket-highlight-value">{{ number_format($ticketDisplay, 2, ',', '.') }} EUR</span>
    </div>
    @endif

    <div class="text-sm text-muted" style="display: flex; flex-direction: column; gap: 0.4rem;">
        @if($lead->appointment_date)
        <p style="color: var(--amber-400);">
            <span class="font-medium">Cita:</span> {{ \Carbon\Carbon::parse($lead->appointment_date)->format('d/m/Y') }} - {{ $lead->appointment_time }}
        </p>
        @endif

        @if($lead->industry)
        <p><span class="font-medium">Industria:</span> {{ $lead->industry }}</p>
        @endif

        @if($lead->city)
        <p><span class="font-medium">Ciudad:</span> {{ $lead->city }}</p>
        @endif

        @if($ticketDisplay && !$showTicketHighlight)
        <p class="flex items-center gap-2">
            <span class="font-medium">{{ $ticketLabel }}</span>
            <span class="text-amber">{{ number_format($ticketDisplay, 2) }} EUR</span>
            @if($commissionStatus)
            <span class="commission-badge {{ $commissionStatus }}">
                {{ $commissionStatus === 'pending' ? 'Por Cobrar' : 'Pagado' }}
            </span>
            @endif
        </p>
        @endif
    </div>

    <div class="lead-card-footer">
        <span>Creado por: {{ $lead->junior->full_name ?? 'N/A' }}</span>
        @if($lead->senior)
        <span>Senior: {{ $lead->senior->full_name }}</span>
        @else
        <span style="color: var(--amber-400);">Disponible</span>
        @endif
    </div>

    @if($lead->isAvailable() && ($isSenior || $isAdmin))
    <div style="margin-top: 0.75rem;">
        <form action="{{ route('leads.accept', $lead) }}" method="POST">
            @csrf
            <button type="submit" class="btn-accept-lead">
                <span>Aceptar Lead</span>
                @if($estimatedTicket)
                <span class="accept-lead-price">{{ number_format($estimatedTicket, 0, ',', '.') }} &euro;</span>
                @endif
            </button>
        </form>
    </div>
    @endif

    @if($isAdmin)
    <div class="lead-card-admin-actions">
        <a href="{{ route('admin.leads.edit', $lead) }}" class="btn-admin-action btn-admin-edit" title="Editar">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Editar
        </a>
        <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('¿Eliminar este lead permanentemente? Esta accion no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-admin-action btn-admin-delete" title="Eliminar">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                Eliminar
            </button>
        </form>
    </div>
    @endif
</div>

<style>
.lead-card-link {
    color: var(--text-primary);
    text-decoration: none;
    transition: color 0.2s;
}
.lead-card-link:hover {
    color: var(--amber-400);
}
.lead-card-status {
    display: inline-flex;
    align-items: center;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
    font-size: 0.65rem;
    font-weight: 600;
    letter-spacing: 0.02em;
    white-space: nowrap;
    border: 1px solid transparent;
}
.lead-card-status.badge-disponible { background: rgba(59, 130, 246, 0.1); color: #60a5fa; border-color: rgba(59, 130, 246, 0.25); }
.lead-card-status.badge-asignado { background: rgba(251, 191, 36, 0.1); color: var(--amber-400); border-color: rgba(251, 191, 36, 0.25); }
.lead-card-status.badge-documentacion_pendiente { background: rgba(245, 158, 11, 0.1); color: #f59e0b; border-color: rgba(245, 158, 11, 0.25); }
.lead-card-status.badge-en_estudio { background: rgba(34, 211, 238, 0.1); color: #22d3ee; border-color: rgba(34, 211, 238, 0.25); }
.lead-card-status.badge-comparativa_lista { background: rgba(20, 184, 166, 0.1); color: #14b8a6; border-color: rgba(20, 184, 166, 0.25); }
.lead-card-status.badge-propuesta_presentada { background: rgba(99, 102, 241, 0.1); color: #818cf8; border-color: rgba(99, 102, 241, 0.25); }
.lead-card-status.badge-aceptado { background: rgba(139, 92, 246, 0.1); color: #a78bfa; border-color: rgba(139, 92, 246, 0.25); }
.lead-card-status.badge-en_tramite { background: rgba(167, 139, 250, 0.1); color: #c4b5fd; border-color: rgba(167, 139, 250, 0.25); }
.lead-card-status.badge-activado { background: rgba(16, 185, 129, 0.1); color: var(--green-400); border-color: rgba(16, 185, 129, 0.25); }
.lead-card-status.badge-perdido { background: rgba(239, 68, 68, 0.1); color: #f87171; border-color: rgba(239, 68, 68, 0.25); }
.lead-card-status.badge-incidencia { background: rgba(236, 72, 153, 0.1); color: #ec4899; border-color: rgba(236, 72, 153, 0.25); }
.ticket-highlight {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(20, 184, 166, 0.06));
    border: 1px solid rgba(16, 185, 129, 0.25);
    border-radius: 10px;
    padding: 0.65rem 1rem;
    margin: 0.25rem 0 0.75rem 0;
}
.ticket-highlight-label {
    font-size: 0.7rem;
    font-weight: 600;
    color: rgba(16, 185, 129, 0.85);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.ticket-highlight-value {
    font-size: 1.15rem;
    font-weight: 700;
    color: #10b981;
    letter-spacing: -0.01em;
}
.lead-card-footer {
    margin-top: 1rem;
    padding-top: 0.75rem;
    border-top: 1px solid var(--border-primary);
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.75rem;
    color: var(--text-muted);
}
.lead-card-admin-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.6rem;
    padding-top: 0.6rem;
    border-top: 1px solid var(--border-primary);
}
.btn-admin-action {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.3rem 0.6rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    border: 1px solid transparent;
    font-family: 'Outfit', sans-serif;
}
.btn-admin-edit {
    background: rgba(59, 130, 246, 0.1);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.25);
}
.btn-admin-edit:hover {
    background: rgba(59, 130, 246, 0.2);
    color: #93bbfd;
}
.btn-admin-delete {
    background: rgba(239, 68, 68, 0.1);
    color: #f87171;
    border-color: rgba(239, 68, 68, 0.25);
}
.btn-admin-delete:hover {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
}
.btn-accept-lead {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 0.7rem 1.25rem;
    background: linear-gradient(135deg, #10b981, #14b8a6);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    font-family: 'Outfit', sans-serif;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25);
}
.btn-accept-lead:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 25px rgba(16, 185, 129, 0.35);
}
.accept-lead-price {
    font-weight: 700;
    font-size: 1rem;
    padding-left: 0.5rem;
    border-left: 1px solid rgba(255, 255, 255, 0.3);
}
.commission-badge {
    display: inline-block;
    font-size: 0.6rem;
    font-weight: 600;
    padding: 0.1rem 0.4rem;
    border-radius: 4px;
    text-transform: uppercase;
}
.commission-badge.pending {
    background: rgba(251, 191, 36, 0.2);
    color: var(--amber-400);
}
.commission-badge.paid {
    background: rgba(16, 185, 129, 0.2);
    color: var(--green-400);
}
</style>
