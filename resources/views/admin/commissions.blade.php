@extends('layouts.app')

@section('title', 'Gestion de Comisiones')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver al Dashboard
</a>

<div class="page-header">
    <h1 class="page-title">Gestion de Comisiones</h1>
    <a href="{{ route('admin.commission-settings') }}" class="btn btn-secondary">Configurar Tarifas</a>
</div>

<!-- Stats -->
<div class="grid grid-3 mb-6">
    <div class="stat-card">
        <div class="stat-value" style="color: var(--amber-400);">{{ number_format($pendingTotal, 2) }} EUR</div>
        <div class="stat-label">Pendientes de Aprobar</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #60a5fa;">{{ number_format($approvedTotal, 2) }} EUR</div>
        <div class="stat-label">Aprobadas (Por Pagar)</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: var(--green-400);">{{ number_format($paidTotal, 2) }} EUR</div>
        <div class="stat-label">Pagadas</div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-6">
    <form method="GET" action="{{ route('admin.commissions') }}" class="flex flex-wrap gap-4 items-center">
        <div style="flex: 1; min-width: 200px;">
            <select name="status" class="form-select">
                <option value="">Todos los estados</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendientes</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Aprobadas</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Pagadas</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Canceladas</option>
            </select>
        </div>
        <div style="flex: 1; min-width: 200px;">
            <select name="user_id" class="form-select">
                <option value="">Todos los usuarios</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->full_name }} ({{ $user->role->label() }})
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-secondary">Filtrar</button>
        @if(request('status') || request('user_id'))
        <a href="{{ route('admin.commissions') }}" class="btn btn-secondary">Limpiar</a>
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
                    <th>Usuario</th>
                    <th>Lead</th>
                    <th>Tipo</th>
                    <th>Importe</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($commissions as $commission)
                <tr>
                    <td>{{ $commission->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="font-medium">{{ $commission->user->full_name }}</div>
                        <span class="badge badge-{{ $commission->user->role->value }}" style="font-size: 0.7rem;">{{ $commission->user->role->label() }}</span>
                    </td>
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
                    <td>
                        <div class="flex gap-2">
                            @if($commission->status === 'pending')
                            <form action="{{ route('admin.commissions.approve', $commission) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Aprobar</button>
                            </form>
                            <form action="{{ route('admin.commissions.cancel', $commission) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">Cancelar</button>
                            </form>
                            @elseif($commission->status === 'approved')
                            <form action="{{ route('admin.commissions.pay', $commission) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">Marcar Pagada</button>
                            </form>
                            @elseif($commission->status === 'paid')
                            <span class="text-muted text-sm">Pagada {{ $commission->paid_at->format('d/m/Y') }}</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $commissions->withQueryString()->links() }}
    </div>
    @else
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M16 8l-8 8M8 8l8 8"/>
        </svg>
        <h3>No hay comisiones</h3>
        <p>Las comisiones se generaran automaticamente cuando se creen, acepten o cierren leads.</p>
    </div>
    @endif
</div>
@endsection
