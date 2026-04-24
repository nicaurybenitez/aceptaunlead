@extends('layouts.app')

@section('title', 'Gestion de Usuarios')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver al Dashboard
</a>

<div class="page-header">
    <h1 class="page-title">Gestion de Usuarios</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 4v16m8-8H4"/>
        </svg>
        Crear Usuario
    </a>
</div>

<!-- Filters -->
<div class="card mb-6">
    <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap gap-4 items-center">
        <div style="min-width: 180px;">
            <select name="status" class="form-select">
                <option value="">Todos los estados</option>
                @foreach(\App\Enums\UserStatus::cases() as $status)
                <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                    {{ $status->label() }}
                </option>
                @endforeach
            </select>
        </div>
        <div style="min-width: 180px;">
            <select name="role" class="form-select">
                <option value="">Todos los roles</option>
                @foreach(\App\Enums\UserRole::cases() as $role)
                <option value="{{ $role->value }}" {{ request('role') === $role->value ? 'selected' : '' }}>
                    {{ $role->label() }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-secondary">Filtrar</button>
            @if(request('status') || request('role'))
            <a href="{{ route('admin.users') }}" class="btn btn-secondary">Limpiar</a>
            @endif
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="card">
    @if($users->count() > 0)
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="{{ $user->status->value === 'pending' ? 'row-highlight' : '' }}">
                    <td>
                        <div class="font-medium">{{ $user->full_name }}</div>
                        @if($user->dni)
                        <div class="text-muted text-xs">DNI: {{ $user->dni }}</div>
                        @endif
                    </td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        @foreach($user->roleEntries as $entry)
                            <span class="badge badge-{{ $entry->role->value }}">{{ $entry->role->label() }}</span>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge badge-{{ $user->status->value }}">{{ $user->status->label() }}</span>
                    </td>
                    <td class="text-muted">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-secondary">Editar</a>
                            @if($user->id !== auth()->id())
                                @if($user->status->value === 'pending' || $user->status->value === 'inactive')
                                <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Aprobar</button>
                                </form>
                                @endif
                                @if($user->status->value === 'active')
                                <form action="{{ route('admin.users.deactivate', $user) }}" method="POST" class="inline" onsubmit="return confirm('¿Desactivar este usuario?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Desactivar</button>
                                </form>
                                @endif
                            @else
                                <span class="text-muted text-sm">(Tu)</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="pagination">
        {{ $users->withQueryString()->links() }}
    </div>
    @endif
    @else
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
        </svg>
        <h3>No hay usuarios</h3>
        <p>No hay usuarios que coincidan con los filtros.</p>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
            Crear Usuario
        </a>
    </div>
    @endif
</div>

<style>
.row-highlight {
    background: rgba(251, 191, 36, 0.1);
}
</style>
@endsection
