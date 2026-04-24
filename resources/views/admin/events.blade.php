@extends('layouts.app')

@section('title', 'Historial de Eventos')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="back-link">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M15 18l-6-6 6-6"/>
    </svg>
    Volver al Dashboard
</a>

<div class="page-header">
    <h1 class="page-title">Historial de Eventos</h1>
</div>

<!-- Filters -->
<div class="card mb-6">
    <form method="GET" action="{{ route('admin.events') }}" class="flex flex-wrap gap-4 items-center">
        <div style="min-width: 200px;">
            <select name="type" class="form-select">
                <option value="">Todos los tipos</option>
                @foreach(\App\Enums\EventType::cases() as $type)
                <option value="{{ $type->value }}" {{ request('type') === $type->value ? 'selected' : '' }}>
                    {{ $type->label() }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-secondary">Filtrar</button>
            @if(request('type'))
            <a href="{{ route('admin.events') }}" class="btn btn-secondary">Limpiar</a>
            @endif
        </div>
    </form>
</div>

<!-- Events Table -->
<div class="card">
    @if($events->count() > 0)
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Lead</th>
                    <th>Usuario</th>
                    <th>Detalles</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr>
                    <td class="text-muted">{{ $event->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @php
                            $typeClasses = [
                                'create' => 'badge-disponible',
                                'accept' => 'badge-asignado',
                                'cancel' => 'badge-pending',
                                'status_change' => 'badge-propuesta_presentada',
                                'file_upload' => 'badge-info',
                                'file_delete' => 'badge-perdido',
                                'admin_assign' => 'badge-pending',
                            ];
                            $typeClass = $typeClasses[$event->event_type->value] ?? '';
                        @endphp
                        <span class="badge {{ $typeClass }}">{{ $event->event_type->label() }}</span>
                    </td>
                    <td>
                        @if($event->lead)
                        <a href="{{ route('leads.show', $event->lead) }}" class="text-amber" style="text-decoration: none;">
                            {{ $event->lead->company_name }}
                        </a>
                        @else
                        <span class="text-muted">Lead eliminado</span>
                        @endif
                    </td>
                    <td class="font-medium">{{ $event->actor->full_name ?? 'Usuario eliminado' }}</td>
                    <td class="text-muted">
                        @if($event->metadata)
                            @if(isset($event->metadata['previous_status']) && isset($event->metadata['new_status']))
                            <span class="text-amber">{{ (\App\Enums\LeadStatus::tryFrom($event->metadata['previous_status']))?->label() ?? ucfirst(str_replace('_', ' ', $event->metadata['previous_status'])) }} → {{ (\App\Enums\LeadStatus::tryFrom($event->metadata['new_status']))?->label() ?? ucfirst(str_replace('_', ' ', $event->metadata['new_status'])) }}</span>
                            @elseif(isset($event->metadata['original_name']))
                            {{ $event->metadata['original_name'] }}
                            @elseif(isset($event->metadata['deleted_file']))
                            Eliminado: {{ $event->metadata['deleted_file'] }}
                            @endif
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($events->hasPages())
    <div class="pagination">
        {{ $events->withQueryString()->links() }}
    </div>
    @endif
    @else
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 6v6l4 2"/>
        </svg>
        <h3>No hay eventos</h3>
        <p>No hay eventos que coincidan con los filtros.</p>
    </div>
    @endif
</div>
@endsection
