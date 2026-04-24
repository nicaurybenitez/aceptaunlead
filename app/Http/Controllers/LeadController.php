<?php

namespace App\Http\Controllers;

use App\Enums\EventType;
use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Models\Lead;
use App\Services\CommissionService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $view = $request->get('view', 'all'); // 'disponibles' o 'gestion' para Senior

        if ($user->hasRole(UserRole::ADMIN)) {
            $query = Lead::query();
        } elseif ($user->hasRole(UserRole::SENIOR)) {
            if ($view === 'disponibles') {
                $query = Lead::where('status', LeadStatus::DISPONIBLE)->whereNull('senior_id');
            } else {
                $query = Lead::where(function ($q) use ($user) {
                    $q->where('senior_id', $user->id);
                    if ($user->hasRole(UserRole::JUNIOR)) {
                        $q->orWhere('junior_id', $user->id);
                    }
                });
            }
        } else {
            $query = Lead::where('junior_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('contact_name', 'like', "%{$search}%")
                  ->orWhere('contact_email', 'like', "%{$search}%");
            });
        }

        $leads = $query->with(['junior', 'senior'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $disponiblesCount = null;
        $gestionCount = null;
        if ($user->hasRole(UserRole::SENIOR) && !$user->hasRole(UserRole::ADMIN)) {
            $disponiblesCount = Lead::where('status', LeadStatus::DISPONIBLE)->whereNull('senior_id')->count();
            $gestionCount = Lead::where('senior_id', $user->id)->count();
        }

        return view('leads.index', compact('leads', 'view', 'disponiblesCount', 'gestionCount'));
    }

    public function create()
    {
        return view('leads.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'initial_note' => 'nullable|string|max:10000',
            'factura' => 'nullable|file|max:10240',
        ]);

        $lead = Lead::create([
            'company_name' => $validated['company_name'],
            'industry' => $validated['industry'] ?? null,
            'city' => $validated['city'] ?? null,
            'contact_name' => $validated['contact_name'],
            'contact_phone' => $validated['contact_phone'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'junior_id' => auth()->id(),
            'status' => LeadStatus::DISPONIBLE,
        ]);

        $lead->logEvent(EventType::CREATE->value);

        // Generate commission for lead creation
        app(CommissionService::class)->onLeadCreated($lead);

        // Add initial note if provided
        if (!empty($validated['initial_note'])) {
            $lead->notes()->create([
                'author_id' => auth()->id(),
                'author_role' => auth()->user()->role->value,
                'content' => $validated['initial_note'],
            ]);
        }

        // Handle factura upload
        if ($request->hasFile('factura')) {
            $file = $request->file('factura');
            $path = $file->storeAs(
                "lead-files/{$lead->id}",
                time() . '_' . $file->getClientOriginalName()
            );

            $lead->logEvent(EventType::FILE_UPLOAD->value, $path, [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ], 'factura');
        }

        return redirect()->route('leads.show', $lead)
            ->with('success', 'Lead creado exitosamente.');
    }

    public function show(Lead $lead)
    {
        $user = auth()->user();

        if (!$user->hasRole(UserRole::ADMIN)) {
            $canAccess = false;
            if ($user->hasRole(UserRole::SENIOR) && ($lead->senior_id === $user->id || $lead->isAvailable())) {
                $canAccess = true;
            }
            if ($user->hasRole(UserRole::JUNIOR) && $lead->junior_id === $user->id) {
                $canAccess = true;
            }
            if (!$canAccess) {
                abort(403);
            }
        }

        $lead->load(['junior', 'senior', 'notes.author', 'events.actor', 'appointments']);

        return view('leads.show', compact('lead'));
    }

    public function accept(Lead $lead)
    {
        if (!$lead->isAvailable()) {
            return back()->withErrors(['error' => 'Este lead ya no está disponible.']);
        }

        $lead->update([
            'senior_id' => auth()->id(),
            'status' => LeadStatus::ASIGNADO,
        ]);

        $lead->logEvent(EventType::ACCEPT->value);

        // Generate commission for accepting lead
        app(CommissionService::class)->onLeadAccepted($lead);

        return redirect()->route('leads.show', $lead)
            ->with('success', 'Lead aceptado exitosamente.');
    }

    public function cancel(Lead $lead)
    {
        $user = auth()->user();

        if (!$user->hasRole(UserRole::ADMIN) && $lead->senior_id !== $user->id) {
            abort(403);
        }

        $previousStatus = $lead->status->value;

        $lead->update([
            'senior_id' => null,
            'status' => LeadStatus::DISPONIBLE,
        ]);

        $lead->logEvent(EventType::CANCEL->value, null, [
            'previous_status' => $previousStatus,
        ]);

        return redirect()->route('leads.index')
            ->with('success', 'Lead devuelto a la cola.');
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $user = auth()->user();

        if (!$user->hasRole(UserRole::ADMIN) && $lead->senior_id !== $user->id) {
            abort(403);
        }

        $allowedStatuses = LeadStatus::values();
        if (!$user->hasRole(UserRole::ADMIN)) {
            $allowedStatuses = ['propuesta_presentada', 'documentacion_pendiente', 'aceptado', 'en_tramite', 'perdido'];
        }

        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', $allowedStatuses),
            'final_ticket' => 'nullable|numeric|min:0',
        ]);

        $previousStatus = $lead->status->value;
        $isClosing = $validated['status'] === LeadStatus::ACTIVADO->value && $previousStatus !== LeadStatus::ACTIVADO->value;

        $updateData = ['status' => $validated['status']];

        // Save final ticket when closing
        if ($isClosing && isset($validated['final_ticket'])) {
            $updateData['final_ticket'] = $validated['final_ticket'];
        }

        $lead->update($updateData);

        $lead->logEvent(EventType::STATUS_CHANGE->value, null, [
            'previous_status' => $previousStatus,
            'new_status' => $validated['status'],
            'final_ticket' => $validated['final_ticket'] ?? null,
        ]);

        // Generate commissions if lead was closed
        if ($isClosing) {
            app(CommissionService::class)->onLeadClosed($lead->fresh());
        }

        return back()->with('success', 'Estado actualizado.');
    }
}
