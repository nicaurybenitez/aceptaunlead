@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<a href="{{ route('admin.users') }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver a Usuarios
</a>

<div class="page-header">
    <h1 class="page-title">Editar Usuario</h1>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Nombre Completo *</label>
            <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Nueva Contrasena</label>
            <input type="password" name="password" class="form-input" placeholder="Dejar vacio para mantener la actual">
            <p class="text-muted text-xs mt-2">Solo completar si deseas cambiar la contrasena.</p>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Roles *</label>
                @php
                    $currentRoles = old('roles', $user->roleEntries->pluck('role')->map(fn($r) => $r->value)->all());
                @endphp
                <div class="flex flex-col gap-2" style="padding: 0.5rem 0;">
                    @foreach(\App\Enums\UserRole::cases() as $role)
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="roles[]" value="{{ $role->value }}"
                            {{ in_array($role->value, $currentRoles) ? 'checked' : '' }}
                            style="width: 1rem; height: 1rem;">
                        <span class="badge badge-{{ $role->value }}">{{ $role->label() }}</span>
                    </label>
                    @endforeach
                </div>
                @error('roles')
                    <p style="color: var(--red-400); font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Estado *</label>
                <select name="status" required class="form-select">
                    <option value="active" {{ old('status', $user->status->value) === 'active' ? 'selected' : '' }}>Activo</option>
                    <option value="pending" {{ old('status', $user->status->value) === 'pending' ? 'selected' : '' }}>Pendiente</option>
                    <option value="inactive" {{ old('status', $user->status->value) === 'inactive' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">DNI</label>
                <input type="text" name="dni" value="{{ old('dni', $user->dni) }}" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Telefono</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input">
            </div>
        </div>

        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ route('admin.users') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>
    </form>
</div>

@if($user->id !== auth()->id())
<div class="card mt-6" style="max-width: 600px; border-color: rgba(239, 68, 68, 0.3);">
    <h3 style="color: var(--red-400); margin-bottom: 1rem;">Zona de Peligro</h3>
    <p class="text-muted mb-4">Acciones que afectan el estado del usuario.</p>

    <div class="flex gap-4">
        @if($user->status->value !== 'active')
        <form action="{{ route('admin.users.approve', $user) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success btn-sm">Activar Usuario</button>
        </form>
        @else
        <form action="{{ route('admin.users.deactivate', $user) }}" method="POST" onsubmit="return confirm('¿Desactivar este usuario?')">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Desactivar Usuario</button>
        </form>
        @endif
    </div>
</div>
@endif
@endsection
