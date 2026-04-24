<?php

namespace App\Http\Controllers;

use App\Enums\DocumentType;
use App\Enums\EventType;
use App\Enums\UserRole;
use App\Models\Lead;
use App\Models\LeadEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function store(Request $request, Lead $lead)
    {
        $user = auth()->user();

        if (!$user->hasRole(UserRole::ADMIN)) {
            if ($user->hasRole(UserRole::JUNIOR) && $lead->junior_id !== $user->id) {
                abort(403);
            }
            if ($user->hasRole(UserRole::SENIOR) && $lead->senior_id !== $user->id) {
                abort(403);
            }
        }

        $validated = $request->validate([
            'document' => 'required|file|max:10240',
            'document_type' => 'required|in:' . implode(',', DocumentType::values()),
        ]);

        $file = $request->file('document');
        $path = $file->storeAs(
            "lead-files/{$lead->id}",
            time() . '_' . $file->getClientOriginalName()
        );

        $lead->logEvent(
            EventType::FILE_UPLOAD->value,
            $path,
            [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ],
            $validated['document_type']
        );

        return back()->with('success', 'Documento subido exitosamente.');
    }

    public function destroy(LeadEvent $event)
    {
        $user = auth()->user();
        $lead = $event->lead;

        if (!$user->hasRole(UserRole::ADMIN) && $lead->senior_id !== $user->id) {
            abort(403);
        }

        if ($event->event_type !== EventType::FILE_UPLOAD || !$event->file_path) {
            abort(404);
        }

        if (Storage::exists($event->file_path)) {
            Storage::delete($event->file_path);
        }

        $lead->logEvent(EventType::FILE_DELETE->value, null, [
            'deleted_file' => $event->metadata['original_name'] ?? basename($event->file_path),
            'original_event_id' => $event->id,
        ]);

        $event->update(['file_path' => null]);

        return back()->with('success', 'Documento eliminado.');
    }

    public function download(LeadEvent $event)
    {
        $user = auth()->user();
        $lead = $event->lead;

        if ($event->event_type !== EventType::FILE_UPLOAD || !$event->file_path) {
            abort(404);
        }

        if ($event->document_type === DocumentType::FACTURA) {
            if (!$user->hasRole(UserRole::ADMIN)) {
                abort(403, 'Solo administradores pueden descargar facturas.');
            }
        }

        if ($event->document_type === DocumentType::COMPARATIVA) {
            if (!$user->hasRole(UserRole::ADMIN)) {
                $canAccess = false;
                if ($user->hasRole(UserRole::JUNIOR) && $lead->junior_id === $user->id) $canAccess = true;
                if ($user->hasRole(UserRole::SENIOR) && $lead->senior_id === $user->id) $canAccess = true;
                if (!$canAccess) abort(403);
            }
        }

        if ($event->document_type === DocumentType::OTRO || $event->document_type === null) {
            if (!$user->hasRole(UserRole::ADMIN)) {
                $canAccess = false;
                if ($user->hasRole(UserRole::JUNIOR) && $lead->junior_id === $user->id) $canAccess = true;
                if ($user->hasRole(UserRole::SENIOR) && $lead->senior_id === $user->id) $canAccess = true;
                if (!$canAccess) abort(403);
            }
        }

        if (!Storage::exists($event->file_path)) {
            abort(404, 'Archivo no encontrado.');
        }

        $filename = $event->metadata['original_name'] ?? basename($event->file_path);

        return Storage::download($event->file_path, $filename);
    }
}
