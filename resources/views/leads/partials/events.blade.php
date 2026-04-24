<div class="card">
    <div class="card-header">
        <h2 class="card-title">Historial</h2>
    </div>

    @if($lead->events->count() > 0)
    <div class="timeline">
        @foreach($lead->events as $index => $event)
        @php
            $iconColors = [
                'create' => 'var(--green-400)',
                'accept' => '#60a5fa',
                'cancel' => 'var(--amber-400)',
                'status_change' => '#a78bfa',
                'file_upload' => '#22d3ee',
                'file_delete' => 'var(--red-400)',
                'admin_assign' => 'var(--amber-400)',
            ];
            $color = $iconColors[$event->event_type->value] ?? 'var(--navy-400)';
        @endphp
        <div class="timeline-item">
            <div class="timeline-marker" style="background: {{ $color }};">
                @switch($event->event_type->value)
                    @case('create')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--navy-950)" stroke-width="2">
                            <path d="M12 4v16m8-8H4"/>
                        </svg>
                        @break
                    @case('accept')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--navy-950)" stroke-width="2">
                            <path d="M5 13l4 4L19 7"/>
                        </svg>
                        @break
                    @case('cancel')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--navy-950)" stroke-width="2">
                            <path d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        @break
                    @case('status_change')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--navy-950)" stroke-width="2">
                            <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        @break
                    @case('file_upload')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--navy-950)" stroke-width="2">
                            <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        @break
                    @case('file_delete')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--navy-950)" stroke-width="2">
                            <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        @break
                    @case('admin_assign')
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--navy-950)" stroke-width="2">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        @break
                    @default
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--navy-950)" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4m0 4h.01"/>
                        </svg>
                @endswitch
            </div>
            <div class="timeline-content">
                <p class="font-medium text-sm" style="color: var(--white);">{{ $event->event_type->label() }}</p>
                <p class="text-muted text-xs">
                    {{ $event->actor->full_name }} - {{ $event->created_at->format('d/m/Y H:i') }}
                </p>
                @if($event->metadata)
                <div class="text-xs text-muted mt-1">
                    @if(isset($event->metadata['previous_status']) && isset($event->metadata['new_status']))
                    <span style="color: var(--amber-400);">{{ (\App\Enums\LeadStatus::tryFrom($event->metadata['previous_status']))?->label() ?? ucfirst(str_replace('_', ' ', $event->metadata['previous_status'])) }} → {{ (\App\Enums\LeadStatus::tryFrom($event->metadata['new_status']))?->label() ?? ucfirst(str_replace('_', ' ', $event->metadata['new_status'])) }}</span>
                    @elseif(isset($event->metadata['original_name']))
                    <span>{{ $event->metadata['original_name'] }}</span>
                    @elseif(isset($event->metadata['deleted_file']))
                    <span>Eliminado: {{ $event->metadata['deleted_file'] }}</span>
                    @endif
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-muted text-center" style="padding: 1.5rem 0;">No hay eventos aun.</p>
    @endif
</div>

<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 14px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: rgba(107, 126, 176, 0.2);
}
.timeline-item {
    position: relative;
    padding-bottom: 1.5rem;
}
.timeline-item:last-child {
    padding-bottom: 0;
}
.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}
.timeline-content {
    padding-left: 0.5rem;
}
</style>
