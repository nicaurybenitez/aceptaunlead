@extends('layouts.app')

@section('title', 'Mis Comisiones')

@section('content')
<div class="page-header" style="flex-direction: column; align-items: flex-start;">
    <h1 class="page-title">Mis Comisiones</h1>
    <p class="page-subtitle">Un sistema disenado para que ningun <strong style="color: var(--text-primary);">Lead caliente</strong> se pierda o retrase</p>
</div>

<!-- Stats -->
<div class="grid grid-4 mb-6">
    <div class="stat-card">
        <div class="stat-value" style="color: var(--amber-400);">{{ number_format($stats['pending'], 2) }} EUR</div>
        <div class="stat-label">Pendientes de Aprobar</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #60a5fa;">{{ number_format($stats['approved'], 2) }} EUR</div>
        <div class="stat-label">Aprobadas (Por Cobrar)</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: var(--green-400);">{{ number_format($stats['paid'], 2) }} EUR</div>
        <div class="stat-label">Cobradas</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ number_format($stats['total'], 2) }} EUR</div>
        <div class="stat-label">Total Acumulado</div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-6">
    <form method="GET" action="{{ route('commissions.index') }}" class="flex flex-wrap gap-4 items-center">
        <div style="min-width: 180px;">
            <select name="status" class="form-select">
                <option value="">Todos los estados</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendientes</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Aprobadas</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Pagadas</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Canceladas</option>
            </select>
        </div>
        <button type="submit" class="btn btn-secondary">Filtrar</button>
        @if(request('status'))
        <a href="{{ route('commissions.index') }}" class="btn btn-secondary">Limpiar</a>
        @endif
    </form>
</div>

<!-- Commissions Table -->
<div class="card">
    @if($commissions->count() > 0)
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Lead</th>
                    <th>Concepto</th>
                    <th>Importe</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($commissions as $commission)
                <tr>
                    <td class="text-muted">{{ $commission->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($commission->lead)
                        <a href="{{ route('leads.show', $commission->lead) }}" class="text-amber" style="text-decoration: none;">
                            {{ $commission->lead->company_name }}
                        </a>
                        @else
                        <span class="text-muted">Lead eliminado</span>
                        @endif
                    </td>
                    <td>{{ $commission->getTypeLabel() }}</td>
                    <td class="font-semibold text-amber">{{ number_format($commission->amount, 2) }} EUR</td>
                    <td>
                        <span class="badge badge-{{ $commission->status }}">{{ $commission->getStatusLabel() }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($commissions->hasPages())
    <div class="pagination">
        {{ $commissions->withQueryString()->links() }}
    </div>
    @endif
    @else
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 6v6l4 2"/>
        </svg>
        <h3>No hay comisiones</h3>
        <p>Las comisiones se generan automaticamente cuando creas, aceptas o cierras leads.</p>
    </div>
    @endif
</div>
@endsection
