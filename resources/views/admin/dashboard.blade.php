@extends('layouts.app')

@section('title', 'Panel de Administracion')

@section('content')
<div class="page-header">
    <h1 class="page-title">Panel de Administracion</h1>
</div>

<!-- Stats Grid -->
<div class="grid grid-5 mb-6">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_leads'] }}</div>
        <div class="stat-label">Total Leads</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #60a5fa;">{{ $stats['leads_disponibles'] }}</div>
        <div class="stat-label">Disponibles</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #fbbf24;">{{ $stats['leads_asignados'] }}</div>
        <div class="stat-label">Asignados</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #f59e0b;">{{ $stats['leads_documentacion_pendiente'] }}</div>
        <div class="stat-label">Doc. Pendiente</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #22d3ee;">{{ $stats['leads_en_estudio'] }}</div>
        <div class="stat-label">En Estudio</div>
    </div>
</div>

<div class="grid grid-6 mb-6">
    <div class="stat-card">
        <div class="stat-value" style="color: #14b8a6;">{{ $stats['leads_comparativa_lista'] }}</div>
        <div class="stat-label">Comparativa Lista</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #818cf8;">{{ $stats['leads_propuesta_presentada'] }}</div>
        <div class="stat-label">Propuesta Presentada</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #a78bfa;">{{ $stats['leads_aceptado'] }}</div>
        <div class="stat-label">Aceptado</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #c4b5fd;">{{ $stats['leads_en_tramite'] }}</div>
        <div class="stat-label">En Tramite</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: var(--green-400);">{{ $stats['leads_activados'] }}</div>
        <div class="stat-label">Activados</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: var(--red-400);">{{ $stats['leads_perdidos'] + $stats['leads_incidencia'] }}</div>
        <div class="stat-label">Perdidos / Incidencia</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-4 mb-6">
    <a href="{{ route('admin.users', ['status' => 'pending']) }}" class="card" style="text-decoration: none; transition: all 0.3s;">
        <div class="flex items-center gap-4">
            <div style="width: 48px; height: 48px; background: rgba(251, 191, 36, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--amber-400)" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ $stats['usuarios_pendientes'] }}</div>
                <div class="stat-label">Usuarios Pendientes</div>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.users') }}" class="card" style="text-decoration: none; transition: all 0.3s;">
        <div class="flex items-center gap-4">
            <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--green-400)" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ $stats['usuarios_activos'] }}</div>
                <div class="stat-label">Usuarios Activos</div>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.commissions') }}" class="card" style="text-decoration: none; transition: all 0.3s;">
        <div class="flex items-center gap-4">
            <div style="width: 48px; height: 48px; background: rgba(139, 92, 246, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
            </div>
            <div>
                <div class="stat-value" style="font-size: 1.5rem;">{{ number_format($stats['comisiones_pendientes'], 0) }} EUR</div>
                <div class="stat-label">Comisiones Pendientes</div>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.commission-settings') }}" class="card" style="text-decoration: none; transition: all 0.3s;">
        <div class="flex items-center gap-4">
            <div style="width: 48px; height: 48px; background: rgba(59, 130, 246, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </div>
            <div>
                <div class="font-semibold" style="color: var(--text-primary);">Configurar</div>
                <div class="stat-label">Tarifas de Comision</div>
            </div>
        </div>
    </a>
</div>

<div class="grid grid-2">
    <!-- Recent Leads -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Leads Recientes</h2>
            <a href="{{ route('leads.index') }}" class="text-amber text-sm" style="text-decoration: none;">Ver todos</a>
        </div>
        @if($recentLeads->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            @foreach($recentLeads as $lead)
            <div class="flex justify-between items-center" style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-primary);">
                <div>
                    <a href="{{ route('leads.show', $lead) }}" class="font-medium" style="color: var(--white); text-decoration: none;">
                        {{ $lead->company_name }}
                    </a>
                    <div class="text-muted text-sm">{{ $lead->junior->full_name ?? 'N/A' }}</div>
                </div>
                <span class="badge badge-{{ $lead->status->value }}">{{ $lead->status->label() }}</span>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-muted">No hay leads aun.</p>
        @endif
    </div>

    <!-- Recent Events -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Actividad Reciente</h2>
            <a href="{{ route('admin.events') }}" class="text-amber text-sm" style="text-decoration: none;">Ver todo</a>
        </div>
        @if($recentEvents->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            @foreach($recentEvents->take(10) as $event)
            <div class="flex items-center gap-4" style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-primary);">
                @php
                    $colors = [
                        'create' => 'var(--green-400)',
                        'accept' => '#60a5fa',
                        'cancel' => 'var(--amber-400)',
                        'status_change' => '#a78bfa',
                        'file_upload' => '#22d3ee',
                        'file_delete' => 'var(--red-400)',
                        'admin_assign' => 'var(--amber-400)',
                    ];
                    $color = $colors[$event->event_type->value] ?? 'var(--navy-400)';
                @endphp
                <div style="width: 8px; height: 8px; background: {{ $color }}; border-radius: 50%;"></div>
                <div style="flex: 1;">
                    <div class="text-sm">
                        <span class="font-medium" style="color: var(--text-primary);">{{ $event->actor->full_name }}</span>
                        <span class="text-muted">- {{ $event->event_type->label() }}</span>
                    </div>
                    <div class="text-muted text-xs">
                        {{ $event->lead->company_name ?? 'Lead eliminado' }} · {{ $event->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-muted">No hay actividad aun.</p>
        @endif
    </div>
</div>
@endsection
