<?php

namespace App\Http\Controllers;

use App\Enums\EventType;
use App\Enums\LeadStatus;
use App\Enums\ProspectStatus;
use App\Models\Lead;
use App\Models\Prospect;
use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProspectController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Prospect::where('setter_id', $user->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('contact_name', 'like', "%{$search}%")
                  ->orWhere('contact_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('batch')) {
            $query->where('import_batch', $request->batch);
        }

        $statusCounts = Prospect::where('setter_id', $user->id)
            ->selectRaw('status, count(*) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status');

        $prospects = $query->orderByRaw("CASE WHEN status = 'pendiente' THEN 0 WHEN status = 'no_contesta' THEN 1 WHEN status = 'contactado' THEN 2 WHEN status = 'interesado' THEN 3 ELSE 4 END")
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        $batches = Prospect::where('setter_id', $user->id)
            ->whereNotNull('import_batch')
            ->selectRaw('import_batch, count(*) as cnt, min(created_at) as imported_at')
            ->groupBy('import_batch')
            ->orderBy('imported_at', 'desc')
            ->get();

        return view('prospects.index', compact('prospects', 'statusCounts', 'batches'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $batch = 'import_' . now()->format('Ymd_His');
        $imported = 0;
        $skipped = 0;
        $errors = [];

        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle, 0, ',');

        if (!$header) {
            return back()->withErrors(['csv_file' => 'El archivo esta vacio o no es un CSV valido.']);
        }

        $header = array_map(function ($col) {
            return strtolower(trim(str_replace(["\xEF\xBB\xBF", '"'], '', $col)));
        }, $header);

        $columnMap = [
            'empresa' => 'company_name', 'company' => 'company_name', 'company_name' => 'company_name', 'nombre_empresa' => 'company_name',
            'contacto' => 'contact_name', 'contact' => 'contact_name', 'contact_name' => 'contact_name', 'nombre' => 'contact_name', 'nombre_contacto' => 'contact_name',
            'telefono' => 'contact_phone', 'phone' => 'contact_phone', 'contact_phone' => 'contact_phone', 'tel' => 'contact_phone', 'movil' => 'contact_phone',
            'email' => 'contact_email', 'correo' => 'contact_email', 'contact_email' => 'contact_email', 'mail' => 'contact_email',
            'industria' => 'industry', 'industry' => 'industry', 'sector' => 'industry',
            'ciudad' => 'city', 'city' => 'city', 'localidad' => 'city', 'poblacion' => 'city',
        ];

        $mappedHeader = [];
        foreach ($header as $col) {
            $mappedHeader[] = $columnMap[$col] ?? null;
        }

        if (!in_array('company_name', $mappedHeader) && !in_array('contact_name', $mappedHeader)) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'El CSV debe tener al menos columna "empresa" o "contacto". Columnas detectadas: ' . implode(', ', $header)]);
        }

        $lineNum = 1;
        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $lineNum++;

            if (count($row) !== count($mappedHeader)) {
                $errors[] = "Linea {$lineNum}: columnas no coinciden";
                $skipped++;
                continue;
            }

            $data = [];
            foreach ($mappedHeader as $i => $field) {
                if ($field) {
                    $data[$field] = trim($row[$i]);
                }
            }

            $companyName = $data['company_name'] ?? ($data['contact_name'] ?? 'Sin nombre');
            $contactName = $data['contact_name'] ?? ($data['company_name'] ?? 'Sin nombre');

            if (empty($companyName) && empty($contactName)) {
                $skipped++;
                continue;
            }

            Prospect::create([
                'setter_id' => auth()->id(),
                'company_name' => $companyName ?: 'Sin nombre',
                'contact_name' => $contactName ?: 'Sin nombre',
                'contact_phone' => $data['contact_phone'] ?? null,
                'contact_email' => $data['contact_email'] ?? null,
                'industry' => $data['industry'] ?? null,
                'city' => $data['city'] ?? null,
                'status' => ProspectStatus::PENDIENTE,
                'import_batch' => $batch,
            ]);

            $imported++;
        }

        fclose($handle);

        $message = "Importacion completada: {$imported} prospectos importados.";
        if ($skipped > 0) {
            $message .= " {$skipped} lineas omitidas.";
        }

        return back()->with('success', $message);
    }

    public function updateStatus(Request $request, Prospect $prospect)
    {
        if ($prospect->setter_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', ProspectStatus::values()),
            'note' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $prospect->status->value;

        $prospect->update([
            'status' => $validated['status'],
            'last_note' => $validated['note'] ?: $prospect->last_note,
            'call_attempts' => $prospect->call_attempts + 1,
            'last_contacted_at' => now(),
        ]);

        $prospect->logs()->create([
            'user_id' => auth()->id(),
            'action' => $validated['status'],
            'note' => $validated['note'],
        ]);

        return back()->with('success', 'Prospecto actualizado.');
    }

    public function convert(Request $request, Prospect $prospect)
    {
        if ($prospect->setter_id !== auth()->id()) {
            abort(403);
        }

        if ($prospect->isConverted()) {
            return back()->withErrors(['error' => 'Este prospecto ya fue convertido a lead.']);
        }

        $validated = $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'note' => 'nullable|string|max:10000',
        ]);

        $lead = Lead::create([
            'company_name' => $prospect->company_name,
            'industry' => $prospect->industry,
            'city' => $prospect->city,
            'contact_name' => $prospect->contact_name,
            'contact_phone' => $prospect->contact_phone,
            'contact_email' => $prospect->contact_email,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'junior_id' => auth()->id(),
            'status' => LeadStatus::DISPONIBLE,
        ]);

        $lead->logEvent(EventType::CREATE->value);

        app(CommissionService::class)->onLeadCreated($lead);

        if (!empty($validated['note'])) {
            $lead->notes()->create([
                'author_id' => auth()->id(),
                'author_role' => auth()->user()->role->value,
                'content' => $validated['note'],
            ]);
        }

        $prospect->update([
            'status' => ProspectStatus::CONVERTIDO,
            'converted_lead_id' => $lead->id,
        ]);

        $prospect->logs()->create([
            'user_id' => auth()->id(),
            'action' => 'convertido',
            'note' => 'Convertido a lead #' . substr($lead->id, 0, 8),
        ]);

        return redirect()->route('leads.show', $lead)
            ->with('success', 'Prospecto convertido a lead exitosamente.');
    }

    public function destroy(Prospect $prospect)
    {
        if ($prospect->setter_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $prospect->logs()->delete();
        $prospect->delete();

        return back()->with('success', 'Prospecto eliminado.');
    }

    public function destroyBatch(Request $request)
    {
        $validated = $request->validate([
            'batch' => 'required|string',
        ]);

        $deleted = Prospect::where('setter_id', auth()->id())
            ->where('import_batch', $validated['batch'])
            ->where('status', '!=', ProspectStatus::CONVERTIDO)
            ->delete();

        return back()->with('success', "{$deleted} prospectos eliminados.");
    }
}
