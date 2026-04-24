@php
    $isAdmin = auth()->user()->isAdmin();
    $isJunior = auth()->user()->isJunior();
    $isSenior = auth()->user()->isSenior();
    $currentUserId = auth()->id();
    $canUpload = $isAdmin
        || ($isJunior && $lead->junior_id === $currentUserId)
        || ($isSenior && $lead->senior_id === $currentUserId);
    $canDelete = $isAdmin || ($isSenior && $lead->senior_id === $currentUserId);
@endphp

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Documentos</h2>
    </div>

    <!-- Upload Form -->
    @if($canUpload)
    <form action="{{ route('leads.documents.store', $lead) }}" method="POST" enctype="multipart/form-data" class="mb-6">
        @csrf
        <div class="flex gap-3 mb-2">
            <select name="document_type" required class="form-select" style="width: auto;">
                <option value="">Tipo de documento</option>
                @foreach(\App\Enums\DocumentType::cases() as $type)
                <option value="{{ $type->value }}">{{ $type->label() }}</option>
                @endforeach
            </select>
            <input type="file" name="document" required class="form-input file-input" style="flex: 1;">
            <button type="submit" class="btn btn-primary btn-sm">Subir</button>
        </div>
        <p class="text-muted text-xs">Maximo 10MB. Las facturas solo pueden ser descargadas por administradores.</p>
    </form>
    @endif

    <!-- Documents List -->
    @php
        $documents = $lead->documents->filter(fn($doc) => $doc->file_path !== null);
    @endphp

    @if($documents->count() > 0)
    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
        @foreach($documents as $document)
        @php
            $docType = $document->document_type;
            $isFactura = $docType === \App\Enums\DocumentType::FACTURA;
            $isComparativa = $docType === \App\Enums\DocumentType::COMPARATIVA;

            // Colores segun tipo
            $typeColors = [
                'factura' => 'var(--red-400)',
                'comparativa' => 'var(--green-400)',
                'otro' => 'var(--navy-400)',
            ];
            $typeColor = $typeColors[$docType?->value ?? 'otro'] ?? 'var(--navy-400)';

            // Puede descargar?
            $canDownload = false;
            if ($isAdmin) {
                $canDownload = true;
            } elseif ($isFactura) {
                $canDownload = false; // Solo admin puede descargar facturas
            } elseif ($isComparativa) {
                // Senior siempre puede ver comparativas
                $canDownload = $isSenior || $isJunior;
            } else {
                // Otros documentos: control normal
                $canDownload = $isJunior || ($isSenior && $lead->senior_id === $currentUserId);
            }
        @endphp
        <div class="flex items-center justify-between" style="padding: 0.75rem; background: rgba(26, 35, 66, 0.5); border-radius: 8px; border-left: 3px solid {{ $typeColor }};">
            <div class="flex items-center gap-3">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="{{ $typeColor }}" stroke-width="2">
                    <path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <div>
                    <div class="flex items-center gap-2">
                        <p class="font-medium text-sm" style="color: var(--white);">{{ $document->metadata['original_name'] ?? basename($document->file_path) }}</p>
                        @if($docType)
                        <span class="badge" style="font-size: 0.65rem; padding: 0.15rem 0.4rem; background: {{ $typeColor }}20; color: {{ $typeColor }}; border: 1px solid {{ $typeColor }}40;">
                            {{ $docType->label() }}
                        </span>
                        @endif
                    </div>
                    <p class="text-muted text-xs">
                        {{ $document->actor->full_name }} - {{ $document->created_at->format('d/m/Y H:i') }}
                        @if(isset($document->metadata['size']))
                        - {{ number_format($document->metadata['size'] / 1024, 1) }} KB
                        @endif
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if($canDownload)
                <a href="{{ route('documents.download', $document) }}" class="btn-icon" title="Descargar">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--amber-400)" stroke-width="2">
                        <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                </a>
                @else
                <span class="btn-icon" title="Solo Admin puede descargar facturas" style="opacity: 0.3; cursor: not-allowed;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </span>
                @endif

                @if($canDelete)
                <form action="{{ route('documents.destroy', $document) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este documento?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-icon" title="Eliminar">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--red-400)" stroke-width="2">
                            <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-muted text-center" style="padding: 1.5rem 0;">No hay documentos aun.</p>
    @endif
</div>
