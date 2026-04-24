@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<a href="{{ route('admin.users') }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver a Usuarios
</a>

<div class="page-header">
    <h1 class="page-title">Crear Usuario</h1>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Nombre Completo *</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}" required class="form-input" placeholder="Nombre y apellidos">
        </div>

        <div class="form-group">
            <label class="form-label">Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="form-input" placeholder="correo@ejemplo.com">
        </div>

        <div class="form-group">
            <label class="form-label">Contrasena *</label>
            <input type="password" name="password" required class="form-input" placeholder="Minimo 8 caracteres">
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Roles *</label>
                <div class="flex flex-col gap-2" style="padding: 0.5rem 0;">
                    @foreach(\App\Enums\UserRole::cases() as $role)
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="roles[]" value="{{ $role->value }}"
                            {{ in_array($role->value, old('roles', [])) ? 'checked' : '' }}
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
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Activo</option>
                    <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pendiente</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">DNI</label>
                <input type="text" name="dni" value="{{ old('dni') }}" class="form-input" placeholder="12345678A">
            </div>

            <div class="form-group">
                <label class="form-label">Telefono</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-input" placeholder="+34 600 000 000">
            </div>
        </div>

        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ route('admin.users') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Crear Usuario</button>
        </div>
    </form>
</div>
@endsection
