<?php

namespace App\Http\Controllers;

use App\Enums\EventType;
use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Commission;
use App\Models\CommissionSetting;
use App\Models\Lead;
use App\Models\LeadEvent;
use App\Models\User;
use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_leads' => Lead::count(),
            'leads_disponibles' => Lead::where('status', LeadStatus::DISPONIBLE)->count(),
            'leads_asignados' => Lead::where('status', LeadStatus::ASIGNADO)->count(),
            'leads_documentacion_pendiente' => Lead::where('status', LeadStatus::DOCUMENTACION_PENDIENTE)->count(),
            'leads_en_estudio' => Lead::where('status', LeadStatus::EN_ESTUDIO)->count(),
            'leads_comparativa_lista' => Lead::where('status', LeadStatus::COMPARATIVA_LISTA)->count(),
            'leads_propuesta_presentada' => Lead::where('status', LeadStatus::PROPUESTA_PRESENTADA)->count(),
            'leads_aceptado' => Lead::where('status', LeadStatus::ACEPTADO)->count(),
            'leads_en_tramite' => Lead::where('status', LeadStatus::EN_TRAMITE)->count(),
            'leads_activados' => Lead::where('status', LeadStatus::ACTIVADO)->count(),
            'leads_perdidos' => Lead::where('status', LeadStatus::PERDIDO)->count(),
            'leads_incidencia' => Lead::where('status', LeadStatus::INCIDENCIA)->count(),
            'usuarios_pendientes' => User::where('status', UserStatus::PENDING)->count(),
            'usuarios_activos' => User::where('status', UserStatus::ACTIVE)->count(),
            'comisiones_pendientes' => Commission::where('status', 'pending')->sum('amount'),
        ];

        $recentLeads = Lead::with(['junior', 'senior'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentEvents = LeadEvent::with(['lead', 'actor'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLeads', 'recentEvents'));
    }

    public function users(Request $request)
    {
        $query = User::with('roleEntries');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $query->whereHas('roleEntries', fn($q) => $q->where('role', $request->role));
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function approve(User $user)
    {
        $user->update(['status' => UserStatus::ACTIVE]);

        return back()->with('success', "Usuario {$user->full_name} aprobado.");
    }

    public function deactivate(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'No puedes desactivar tu propia cuenta.']);
        }

        $user->update(['status' => UserStatus::INACTIVE]);

        return back()->with('success', "Usuario {$user->full_name} desactivado.");
    }

    public function createUser()
    {
        return view('admin.users-create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'roles' => 'required|array|min:1',
            'roles.*' => 'in:junior,senior,admin',
            'status' => 'required|in:active,pending,inactive',
            'dni' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => UserStatus::from($validated['status']),
            'dni' => $validated['dni'] ?? null,
        ]);

        $user->syncRoles($validated['roles']);

        return redirect()->route('admin.users')->with('success', 'Usuario creado exitosamente.');
    }

    public function editUser(User $user)
    {
        $user->load('roleEntries');
        return view('admin.users-edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'roles' => 'required|array|min:1',
            'roles.*' => 'in:junior,senior,admin',
            'status' => 'required|in:active,pending,inactive',
            'dni' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
        ]);

        $data = [
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'status' => UserStatus::from($validated['status']),
            'dni' => $validated['dni'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);
        $user->syncRoles($validated['roles']);

        return redirect()->route('admin.users')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function reassign(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'senior_id' => 'nullable|exists:users,id',
        ]);

        $newSeniorId = $validated['senior_id'] ?: null;

        if ($newSeniorId) {
            $senior = User::find($newSeniorId);
            if (!$senior->hasRole(UserRole::SENIOR) && !$senior->hasRole(UserRole::ADMIN)) {
                return back()->withErrors(['senior_id' => 'El usuario seleccionado no es senior ni admin.']);
            }
        }

        $previousSeniorId = $lead->senior_id;

        $lead->update(['senior_id' => $newSeniorId]);

        $lead->logEvent(EventType::ADMIN_ASSIGN->value, null, [
            'previous_senior_id' => $previousSeniorId,
            'new_senior_id' => $newSeniorId,
        ]);

        return back()->with('success', 'Lead reasignado exitosamente.');
    }

    public function editLead(Lead $lead)
    {
        $lead->load(['junior', 'senior']);
        $seniors = User::with('roleEntries')
            ->whereHas('roleEntries', fn($q) => $q->whereIn('role', ['senior', 'admin']))
            ->where('status', 'active')->get();
        return view('admin.leads-edit', compact('lead', 'seniors'));
    }

    public function updateLead(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'status' => 'required|in:' . implode(',', LeadStatus::values()),
            'final_ticket' => 'nullable|numeric|min:0',
            'senior_id' => 'nullable|exists:users,id',
        ]);

        $previousStatus = $lead->status->value;
        $previousTicket = $lead->final_ticket;
        $isClosing = $validated['status'] === LeadStatus::ACTIVADO->value && $previousStatus !== LeadStatus::ACTIVADO->value;
        $ticketChanged = isset($validated['final_ticket']) && $validated['final_ticket'] != $previousTicket && $lead->status->value === LeadStatus::ACTIVADO->value;

        $lead->update([
            'company_name' => $validated['company_name'],
            'industry' => $validated['industry'],
            'city' => $validated['city'],
            'contact_name' => $validated['contact_name'],
            'contact_phone' => $validated['contact_phone'],
            'contact_email' => $validated['contact_email'],
            'status' => $validated['status'],
            'final_ticket' => $validated['final_ticket'] ?? null,
            'senior_id' => $validated['senior_id'] ?: null,
        ]);

        // Log status change if changed
        if ($previousStatus !== $validated['status']) {
            $lead->logEvent(EventType::STATUS_CHANGE->value, null, [
                'previous_status' => $previousStatus,
                'new_status' => $validated['status'],
            ]);
        }

        // Generate commissions if lead was just closed
        if ($isClosing) {
            app(CommissionService::class)->onLeadClosed($lead->fresh());
        }

        // Recalculate commissions if ticket changed on already closed lead
        if ($ticketChanged) {
            app(CommissionService::class)->recalculateCommissions($lead->fresh());
        }

        return redirect()->route('leads.show', $lead)->with('success', 'Lead actualizado exitosamente.');
    }

    public function destroyLead(Lead $lead)
    {
        $companyName = $lead->company_name;

        Commission::where('lead_id', $lead->id)->delete();
        $lead->notes()->delete();
        $lead->events()->delete();
        $lead->delete();

        return redirect()->route('leads.index')->with('success', "Lead \"{$companyName}\" eliminado permanentemente.");
    }

    public function events(Request $request)
    {
        $query = LeadEvent::with(['lead', 'actor']);

        if ($request->filled('type')) {
            $query->where('event_type', $request->type);
        }

        if ($request->filled('lead_id')) {
            $query->where('lead_id', $request->lead_id);
        }

        $events = $query->orderBy('created_at', 'desc')->paginate(50);

        return view('admin.events', compact('events'));
    }

    public function commissionSettings()
    {
        $settings = CommissionSetting::current();
        return view('admin.commission-settings', compact('settings'));
    }

    public function updateCommissionSettings(Request $request)
    {
        $validated = $request->validate([
            'junior_per_lead' => 'required|numeric|min:0',
            'junior_per_closed' => 'required|numeric|min:0',
            'junior_percentage' => 'required|numeric|min:0|max:100',
            'senior_per_accepted' => 'required|numeric|min:0',
            'senior_per_closed' => 'required|numeric|min:0',
            'senior_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $settings = CommissionSetting::current();
        $settings->update($validated);

        return back()->with('success', 'Configuracion de comisiones actualizada.');
    }

    public function commissions(Request $request)
    {
        $query = Commission::with(['user.roleEntries', 'lead']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $commissions = $query->orderBy('created_at', 'desc')->paginate(50);

        $pendingTotal = Commission::where('status', 'pending')->sum('amount');
        $approvedTotal = Commission::where('status', 'approved')->sum('amount');
        $paidTotal = Commission::where('status', 'paid')->sum('amount');

        $users = User::where('status', UserStatus::ACTIVE)->get();

        return view('admin.commissions', compact('commissions', 'pendingTotal', 'approvedTotal', 'paidTotal', 'users'));
    }

    public function approveCommission(Commission $commission)
    {
        $commission->update(['status' => 'approved']);
        return back()->with('success', 'Comision aprobada.');
    }

    public function payCommission(Commission $commission)
    {
        $commission->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        return back()->with('success', 'Comision marcada como pagada.');
    }

    public function cancelCommission(Commission $commission)
    {
        $commission->update(['status' => 'cancelled']);
        return back()->with('success', 'Comision cancelada.');
    }

    public function bulkPayCommissions(Request $request)
    {
        $validated = $request->validate([
            'commission_ids' => 'required|array',
            'commission_ids.*' => 'exists:commissions,id',
        ]);

        Commission::whereIn('id', $validated['commission_ids'])
            ->where('status', 'approved')
            ->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

        return back()->with('success', 'Comisiones marcadas como pagadas.');
    }
}
