@php
    $canWrite = $canWriteNotes ?? true;
    $isPreview = $seniorPreview ?? false;
@endphp

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Notas</h2>
    </div>

    <!-- Add Note Form - Solo si puede escribir -->
    @if($canWrite)
    <form action="{{ route('leads.notes.store', $lead) }}" method="POST" class="mb-6">
        @csrf
        <div class="form-group">
            <textarea name="content" rows="3" required placeholder="Escribe una nota..." class="form-input"></textarea>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="btn btn-primary btn-sm">Agregar Nota</button>
        </div>
    </form>
    @else
    <div class="mb-6 p-3" style="background: rgba(100, 100, 100, 0.1); border-radius: 8px; text-align: center;">
        <p class="text-muted text-sm">Acepta el lead para poder escribir notas</p>
    </div>
    @endif

    <!-- Notes List -->
    @php
        // Si es senior en preview, solo mostrar notas del junior
        $notesToShow = $isPreview
            ? $lead->notes->where('author_role', \App\Enums\UserRole::JUNIOR)
            : $lead->notes;
    @endphp

    @if($notesToShow->count() > 0)
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        @foreach($notesToShow as $note)
        @php
            $borderColors = [
                'admin' => 'var(--red-400)',
                'senior' => '#60a5fa',
                'junior' => 'var(--green-400)',
            ];
            $borderColor = $borderColors[$note->author_role->value] ?? 'var(--navy-400)';
            $badgeClasses = [
                'admin' => 'badge-admin',
                'senior' => 'badge-senior',
                'junior' => 'badge-junior',
            ];
            $badgeClass = $badgeClasses[$note->author_role->value] ?? '';
        @endphp
        <div style="border-left: 4px solid {{ $borderColor }}; padding-left: 1rem; padding: 0.75rem 0 0.75rem 1rem;">
            <div class="flex justify-between items-start mb-1">
                <span class="font-medium" style="color: var(--white);">{{ $note->author->full_name }}</span>
                <span class="text-muted text-xs">{{ $note->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <span class="badge {{ $badgeClass }}" style="font-size: 0.7rem; margin-bottom: 0.5rem; display: inline-block;">
                {{ $note->author_role->label() }}
            </span>
            <p class="text-muted" style="white-space: pre-wrap;">{{ $note->content }}</p>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-muted text-center" style="padding: 1.5rem 0;">No hay notas aun.</p>
    @endif
</div>
