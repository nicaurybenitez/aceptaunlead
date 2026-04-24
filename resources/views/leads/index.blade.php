@extends('layouts.app')

@section('title', 'Leads')

@php
    $isSenior = auth()->user()->isSenior();
    $isJunior = auth()->user()->isJunior();
    $currentView = $view ?? 'all';
@endphp

@section('content')
<div class="page-header">
    <h1 class="page-title">Leads</h1>
    @if($isJunior)
    <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 4v16m8-8H4"/>
        </svg>
        Nuevo Lead
    </a>
    @endif
</div>

{{-- Tabs para Senior --}}
@if($isSenior)
<div class="tabs mb-6">
    <a href="{{ route('leads.index', ['view' => 'gestion']) }}"
       class="tab {{ $currentView !== 'disponibles' ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Mis Leads
        @if(isset($gestionCount))
        <span class="tab-badge">{{ $gestionCount }}</span>
        @endif
    </a>
    <a href="{{ route('leads.index', ['view' => 'disponibles']) }}"
       class="tab {{ $currentView === 'disponibles' ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Leads Disponibles
        @if(isset($disponiblesCount) && $disponiblesCount > 0)
        <span class="tab-badge highlight">{{ $disponiblesCount }}</span>
        @endif
    </a>
</div>
@endif

<!-- Filters -->
<div class="card mb-6">
    <form method="GET" action="{{ route('leads.index') }}" class="flex flex-wrap gap-4 items-center">
        @if($isSenior)
        <input type="hidden" name="view" value="{{ $currentView }}">
        @endif
        <div style="flex: 1; min-width: 200px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por empresa, contacto o email..."
                class="form-input">
        </div>
        <div style="min-width: 180px;">
            <select name="status" class="form-select">
                <option value="">Todos los estados</option>
                @foreach(\App\Enums\LeadStatus::cases() as $status)
                <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                    {{ $status->label() }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-secondary">Filtrar</button>
            @if(request('search') || request('status'))
            <a href="{{ route('leads.index', $isSenior ? ['view' => $currentView] : []) }}" class="btn btn-secondary">Limpiar</a>
            @endif
        </div>
    </form>
</div>

<!-- Leads Grid -->
@if($leads->count() > 0)
<div class="grid grid-3">
    @foreach($leads as $lead)
    <x-lead-card :lead="$lead" />
    @endforeach
</div>

<!-- Pagination -->
<div class="pagination">
    {{ $leads->withQueryString()->links() }}
</div>
@else
<div class="empty-state">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    <h3>No hay leads</h3>
    <p>
        @if($isJunior)
        Comienza creando tu primer lead.
        @elseif($isSenior && $currentView === 'disponibles')
        No hay leads disponibles en este momento.
        @elseif($isSenior)
        Aun no has aceptado ningun lead. Revisa los <a href="{{ route('leads.index', ['view' => 'disponibles']) }}" class="text-amber">leads disponibles</a>.
        @else
        No se encontraron leads con los filtros aplicados.
        @endif
    </p>
    @if($isJunior)
    <a href="{{ route('leads.create') }}" class="btn btn-primary" style="margin-top: 1rem; padding: 0.5rem 1rem; font-size: 0.85rem;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 4v16m8-8H4"/>
        </svg>
        Crear Lead
    </a>
    @endif
</div>
@endif

<style>
.tabs {
    display: flex;
    gap: 0.5rem;
    border-bottom: 1px solid var(--border-primary);
    padding-bottom: 0;
}
.tab {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    color: var(--text-muted);
    text-decoration: none;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
    transition: all 0.2s;
}
.tab:hover {
    color: var(--text-primary);
}
.tab.active {
    color: var(--amber-400);
    border-bottom-color: var(--amber-400);
}
.tab-badge {
    background: rgba(100, 100, 100, 0.3);
    padding: 0.15rem 0.5rem;
    border-radius: 10px;
    font-size: 0.75rem;
    font-weight: 600;
}
.tab-badge.highlight {
    background: rgba(251, 191, 36, 0.2);
    color: var(--amber-400);
}
</style>
@endsection
