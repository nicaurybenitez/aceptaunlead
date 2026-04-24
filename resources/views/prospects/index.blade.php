@extends('layouts.app')

@section('title', 'Mis Prospectos')

@php
    $totalCount = $statusCounts->sum();
    $pendienteCount = $statusCounts->get('pendiente', 0);
    $contactadoCount = $statusCounts->get('contactado', 0);
    $interesadoCount = $statusCounts->get('interesado', 0);
    $noContestaCount = $statusCounts->get('no_contesta', 0);
    $rechazadoCount = $statusCounts->get('rechazado', 0);
    $convertidoCount = $statusCounts->get('convertido', 0);
@endphp

@section('content')
<div class="page-header">
    <h1 class="page-title">Mis Prospectos</h1>
    <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('importModal').style.display='flex'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/>
            <line x1="12" y1="3" x2="12" y2="15"/>
        </svg>
        Importar CSV
    </button>
</div>

<!-- Stats -->
<div class="grid grid-6 mb-6">
    <div class="stat-card stat-card-sm">
        <div class="stat-value" style="font-size: 1.5rem;">{{ $totalCount }}</div>
        <div class="stat-label">Total</div>
    </div>
    <div class="stat-card stat-card-sm">
        <div class="stat-value" style="font-size: 1.5rem; color: #60a5fa;">{{ $pendienteCount }}</div>
        <div class="stat-label">Pendientes</div>
    </div>
    <div class="stat-card stat-card-sm">
        <div class="stat-value" style="font-size: 1.5rem; color: #fbbf24;">{{ $contactadoCount }}</div>
        <div class="stat-label">Contactados</div>
    </div>
    <div class="stat-card stat-card-sm">
        <div class="stat-value" style="font-size: 1.5rem; color: #14b8a6;">{{ $interesadoCount }}</div>
        <div class="stat-label">Interesados</div>
    </div>
    <div class="stat-card stat-card-sm">
        <div class="stat-value" style="font-size: 1.5rem; color: #f97316;">{{ $noContestaCount }}</div>
        <div class="stat-label">No contesta</div>
    </div>
    <div class="stat-card stat-card-sm">
        <div class="stat-value" style="font-size: 1.5rem; color: var(--green-400);">{{ $convertidoCount }}</div>
        <div class="stat-label">Convertidos</div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-6">
    <form method="GET" action="{{ route('prospects.index') }}" class="flex flex-wrap gap-4 items-center">
        <div style="flex: 1; min-width: 200px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por empresa, contacto o telefono..." class="form-input">
        </div>
        <div style="min-width: 160px;">
            <select name="status" class="form-select">
                <option value="">Todos los estados</option>
                @foreach(\App\Enums\ProspectStatus::cases() as $status)
                <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                    {{ $status->label() }} ({{ $statusCounts->get($status->value, 0) }})
                </option>
                @endforeach
            </select>
        </div>
        @if($batches->count() > 0)
        <div style="min-width: 160px;">
            <select name="batch" class="form-select">
                <option value="">Todas las importaciones</option>
                @foreach($batches as $b)
                <option value="{{ $b->import_batch }}" {{ request('batch') === $b->import_batch ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::parse($b->imported_at)->format('d/m H:i') }} ({{ $b->cnt }})
                </option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="flex gap-2">
            <button type="submit" class="btn btn-secondary">Filtrar</button>
            @if(request('search') || request('status') || request('batch'))
            <a href="{{ route('prospects.index') }}" class="btn btn-secondary">Limpiar</a>
            @endif
        </div>
    </form>
</div>

<!-- Prospects Table -->
@if($prospects->count() > 0)
<div class="card" style="padding: 0; overflow: hidden;">
    <table class="prospect-table">
        <thead>
            <tr>
                <th>Empresa</th>
                <th>Contacto</th>
                <th>Telefono</th>
                <th>Ciudad</th>
                <th>Estado</th>
                <th>Intentos</th>
                <th>Ultimo contacto</th>
                <th style="width: 280px;">Accion</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prospects as $prospect)
            <tr class="prospect-row {{ $prospect->isConverted() ? 'converted' : '' }}">
                <td>
                    <div class="font-semibold" style="color: var(--text-primary);">{{ $prospect->company_name }}</div>
                    @if($prospect->industry)
                    <div class="text-xs text-muted">{{ $prospect->industry }}</div>
                    @endif
                </td>
                <td>{{ $prospect->contact_name }}</td>
                <td>
                    @if($prospect->contact_phone)
                    <a href="tel:{{ $prospect->contact_phone }}" class="text-amber">{{ $prospect->contact_phone }}</a>
                    @else
                    <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $prospect->city ?? '-' }}</td>
                <td><span class="badge badge-prospect-{{ $prospect->status->value }}">{{ $prospect->status->label() }}</span></td>
                <td class="text-center">{{ $prospect->call_attempts }}</td>
                <td class="text-muted text-sm">{{ $prospect->last_contacted_at ? $prospect->last_contacted_at->diffForHumans() : '-' }}</td>
                <td>
                    @if(!$prospect->isConverted())
                    <div class="flex gap-2 items-center">
                        <button type="button" class="btn-action btn-action-log" onclick="openLogModal('{{ $prospect->id }}', '{{ addslashes($prospect->company_name) }}')" title="Registrar contacto">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        </button>
                        @if(in_array($prospect->status->value, ['contactado', 'interesado']))
                        <button type="button" class="btn-action btn-action-convert" onclick="openConvertModal('{{ $prospect->id }}', '{{ addslashes($prospect->company_name) }}', '{{ addslashes($prospect->contact_name) }}')" title="Convertir a Lead">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Lead
                        </button>
                        @endif
                        <form action="{{ route('prospects.destroy', $prospect) }}" method="POST" onsubmit="return confirm('¿Eliminar este prospecto?')" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-action-delete" title="Eliminar">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                            </button>
                        </form>
                    </div>
                    @else
                    <a href="{{ route('leads.show', $prospect->converted_lead_id) }}" class="btn btn-sm btn-success" style="font-size: 0.75rem;">
                        Ver Lead
                    </a>
                    @endif
                </td>
            </tr>
            @if($prospect->last_note)
            <tr class="prospect-note-row {{ $prospect->isConverted() ? 'converted' : '' }}">
                <td colspan="8">
                    <div class="prospect-last-note">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                        {{ $prospect->last_note }}
                    </div>
                </td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $prospects->withQueryString()->links() }}
</div>
@else
<div class="empty-state">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
        <circle cx="9" cy="7" r="4"/>
        <path d="M23 21v-2a4 4 0 00-3-3.87"/>
        <path d="M16 3.13a4 4 0 010 7.75"/>
    </svg>
    <h3>No hay prospectos</h3>
    <p>Importa un archivo CSV para comenzar a gestionar tus prospectos.</p>
    <button type="button" class="btn btn-primary" style="margin-top: 1rem;" onclick="document.getElementById('importModal').style.display='flex'">
        Importar CSV
    </button>
</div>
@endif

<!-- Modal Import CSV -->
<div id="importModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 550px; width: 90%; margin: 2rem;">
        <div class="card-header">
            <h2 class="card-title">Importar Prospectos</h2>
            <button type="button" onclick="document.getElementById('importModal').style.display='none'" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem;">&times;</button>
        </div>

        <form action="{{ route('prospects.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Archivo CSV</label>
                <input type="file" name="csv_file" accept=".csv,.txt" required class="form-input file-input">
            </div>

            <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
                <div class="text-sm font-semibold mb-2" style="color: #60a5fa;">Formato del CSV</div>
                <div class="text-xs text-muted" style="line-height: 1.6;">
                    Columnas aceptadas (primera fila = cabecera):<br>
                    <code style="color: var(--text-primary);">empresa, contacto, telefono, email, industria, ciudad</code><br>
                    Tambien acepta en ingles: company, contact, phone, email, industry, city<br><br>
                    Ejemplo:<br>
                    <code style="color: var(--text-primary); font-size: 0.7rem;">empresa,contacto,telefono,email,ciudad<br>Bar Pepe,Juan Lopez,612345678,juan@bar.com,Madrid</code>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('importModal').style.display='none'">Cancelar</button>
                <button type="submit" class="btn btn-primary">Importar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Log Contacto -->
<div id="logModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 450px; width: 90%; margin: 2rem;">
        <div class="card-header">
            <h2 class="card-title">Registrar Contacto</h2>
            <button type="button" onclick="document.getElementById('logModal').style.display='none'" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem;">&times;</button>
        </div>
        <div class="text-muted text-sm mb-4" id="logModalCompany"></div>

        <form id="logForm" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label class="form-label">Resultado de la llamada</label>
                <div class="status-options">
                    <label class="status-option">
                        <input type="radio" name="status" value="contactado" required>
                        <span class="status-option-label badge-prospect-contactado">Contactado</span>
                    </label>
                    <label class="status-option">
                        <input type="radio" name="status" value="interesado">
                        <span class="status-option-label badge-prospect-interesado">Interesado</span>
                    </label>
                    <label class="status-option">
                        <input type="radio" name="status" value="no_contesta">
                        <span class="status-option-label badge-prospect-no_contesta">No contesta</span>
                    </label>
                    <label class="status-option">
                        <input type="radio" name="status" value="rechazado">
                        <span class="status-option-label badge-prospect-rechazado">Rechazado</span>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nota (opcional)</label>
                <textarea name="note" rows="3" class="form-input" placeholder="Que hablaste? Que necesita?"></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('logModal').style.display='none'">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Convertir a Lead -->
<div id="convertModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 450px; width: 90%; margin: 2rem;">
        <div class="card-header">
            <h2 class="card-title">Convertir a Lead</h2>
            <button type="button" onclick="document.getElementById('convertModal').style.display='none'" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem;">&times;</button>
        </div>
        <div class="text-muted text-sm mb-2" id="convertModalCompany"></div>
        <div class="text-muted text-xs mb-4" id="convertModalContact"></div>

        <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; padding: 0.75rem 1rem; margin-bottom: 1.5rem;">
            <div class="text-xs" style="color: var(--green-400);">Los datos del prospecto (empresa, contacto, telefono, email, ciudad, industria) se copiaran automaticamente al lead.</div>
        </div>

        <form id="convertForm" method="POST">
            @csrf

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Fecha de la Cita *</label>
                    <input type="date" name="appointment_date" required class="form-input" min="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Hora de la Cita *</label>
                    <input type="time" name="appointment_time" required class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nota para el Closer (opcional)</label>
                <textarea name="note" rows="3" class="form-input" placeholder="Contexto, necesidades del cliente..."></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('convertModal').style.display='none'">Cancelar</button>
                <button type="submit" class="btn btn-success">Convertir a Lead</button>
            </div>
        </form>
    </div>
</div>

<script>
function openLogModal(prospectId, company) {
    document.getElementById('logModalCompany').textContent = company;
    document.getElementById('logForm').action = '/prospects/' + prospectId + '/status';
    document.getElementById('logForm').querySelectorAll('input[name="status"]').forEach(r => r.checked = false);
    document.getElementById('logForm').querySelector('textarea[name="note"]').value = '';
    document.getElementById('logModal').style.display = 'flex';
}

function openConvertModal(prospectId, company, contact) {
    document.getElementById('convertModalCompany').textContent = company;
    document.getElementById('convertModalContact').textContent = 'Contacto: ' + contact;
    document.getElementById('convertForm').action = '/prospects/' + prospectId + '/convert';
    document.getElementById('convertForm').querySelector('input[name="appointment_date"]').value = '';
    document.getElementById('convertForm').querySelector('input[name="appointment_time"]').value = '';
    document.getElementById('convertForm').querySelector('textarea[name="note"]').value = '';
    document.getElementById('convertModal').style.display = 'flex';
}
</script>

<style>
.grid-6 { grid-template-columns: repeat(6, 1fr); }
@media (max-width: 900px) {
    .grid-6 { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 600px) {
    .grid-6 { grid-template-columns: repeat(2, 1fr); }
}
.stat-card-sm { padding: 0.75rem 1rem; }
.stat-card-sm .stat-label { font-size: 0.65rem; }

.prospect-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
}
.prospect-table th {
    text-align: left;
    padding: 0.75rem 1rem;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-muted);
    border-bottom: 1px solid var(--border-primary);
    background: rgba(0,0,0,0.1);
}
.prospect-table td {
    padding: 0.65rem 1rem;
    border-bottom: 1px solid var(--border-primary);
    color: var(--text-secondary);
}
.prospect-row:hover td {
    background: rgba(251, 191, 36, 0.03);
}
.prospect-row.converted td {
    opacity: 0.5;
}
.prospect-note-row td {
    padding: 0 1rem 0.65rem 1rem;
    border-bottom: 1px solid var(--border-primary);
}
.prospect-note-row.converted td {
    opacity: 0.5;
}
.prospect-last-note {
    display: flex;
    align-items: flex-start;
    gap: 0.4rem;
    font-size: 0.75rem;
    color: var(--text-muted);
    font-style: italic;
    padding-left: 0.5rem;
}

.badge-prospect-pendiente { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
.badge-prospect-contactado { background: rgba(251, 191, 36, 0.2); color: #fbbf24; }
.badge-prospect-interesado { background: rgba(20, 184, 166, 0.2); color: #14b8a6; }
.badge-prospect-no_contesta { background: rgba(245, 158, 11, 0.2); color: #f97316; }
.badge-prospect-rechazado { background: rgba(239, 68, 68, 0.2); color: #f87171; }
.badge-prospect-convertido { background: rgba(16, 185, 129, 0.2); color: var(--green-400); }

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.3rem 0.5rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.2s;
    font-family: 'Outfit', sans-serif;
}
.btn-action-log {
    background: rgba(59, 130, 246, 0.1);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.25);
}
.btn-action-log:hover {
    background: rgba(59, 130, 246, 0.2);
}
.btn-action-convert {
    background: rgba(16, 185, 129, 0.1);
    color: var(--green-400);
    border-color: rgba(16, 185, 129, 0.25);
}
.btn-action-convert:hover {
    background: rgba(16, 185, 129, 0.2);
}
.btn-action-delete {
    background: rgba(239, 68, 68, 0.05);
    color: var(--text-muted);
    border-color: transparent;
}
.btn-action-delete:hover {
    background: rgba(239, 68, 68, 0.15);
    color: #f87171;
    border-color: rgba(239, 68, 68, 0.25);
}

.status-options {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.5rem;
}
.status-option {
    cursor: pointer;
}
.status-option input[type="radio"] {
    display: none;
}
.status-option-label {
    display: inline-block;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 2px solid transparent;
    transition: all 0.2s;
}
.status-option input[type="radio"]:checked + .status-option-label {
    border-color: currentColor;
    transform: scale(1.05);
}

@media (max-width: 900px) {
    .prospect-table { font-size: 0.75rem; }
    .prospect-table th, .prospect-table td { padding: 0.5rem 0.5rem; }
}
</style>
@endsection
