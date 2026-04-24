<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\CommissionSetting;
use App\Models\Lead;
use App\Models\User;

class CommissionService
{
    public function onLeadCreated(Lead $lead): void
    {
        $settings = CommissionSetting::current();

        if ($settings->junior_per_lead > 0) {
            Commission::create([
                'user_id' => $lead->junior_id,
                'lead_id' => $lead->id,
                'type' => 'lead_created',
                'amount' => $settings->junior_per_lead,
                'description' => "Comision por crear lead: {$lead->company_name}",
                'status' => 'pending',
            ]);
        }
    }

    public function onLeadAccepted(Lead $lead): void
    {
        $settings = CommissionSetting::current();

        if ($settings->senior_per_accepted > 0 && $lead->senior_id) {
            Commission::create([
                'user_id' => $lead->senior_id,
                'lead_id' => $lead->id,
                'type' => 'lead_accepted',
                'amount' => $settings->senior_per_accepted,
                'description' => "Comision por aceptar lead: {$lead->company_name}",
                'status' => 'pending',
            ]);
        }
    }

    public function onLeadClosed(Lead $lead): void
    {
        $settings = CommissionSetting::current();
        $ticketAmount = $lead->final_ticket ?? 0;

        if ($ticketAmount <= 0) {
            return;
        }

        // Comision para Junior (porcentaje del ticket)
        if ($settings->junior_percentage > 0) {
            $juniorAmount = $ticketAmount * $settings->junior_percentage / 100;

            Commission::create([
                'user_id' => $lead->junior_id,
                'lead_id' => $lead->id,
                'type' => 'lead_closed_junior',
                'amount' => $juniorAmount,
                'description' => "Comision por cierre ({$settings->junior_percentage}%): {$lead->company_name}",
                'status' => 'pending',
            ]);
        }

        // Comision para Senior (porcentaje del ticket)
        if ($lead->senior_id && $settings->senior_percentage > 0) {
            $seniorAmount = $ticketAmount * $settings->senior_percentage / 100;

            Commission::create([
                'user_id' => $lead->senior_id,
                'lead_id' => $lead->id,
                'type' => 'lead_closed_senior',
                'amount' => $seniorAmount,
                'description' => "Comision por cierre ({$settings->senior_percentage}%): {$lead->company_name}",
                'status' => 'pending',
            ]);
        }
    }

    public function recalculateCommissions(Lead $lead): void
    {
        $settings = CommissionSetting::current();
        $ticketAmount = $lead->final_ticket ?? 0;

        // Delete existing closing commissions for this lead (only pending ones)
        Commission::where('lead_id', $lead->id)
            ->whereIn('type', ['lead_closed_junior', 'lead_closed_senior'])
            ->where('status', 'pending')
            ->delete();

        if ($ticketAmount <= 0) {
            return;
        }

        // Recreate Junior commission
        if ($settings->junior_percentage > 0) {
            $juniorAmount = $ticketAmount * $settings->junior_percentage / 100;

            Commission::create([
                'user_id' => $lead->junior_id,
                'lead_id' => $lead->id,
                'type' => 'lead_closed_junior',
                'amount' => $juniorAmount,
                'description' => "Comision actualizada ({$settings->junior_percentage}%): {$lead->company_name}",
                'status' => 'pending',
            ]);
        }

        // Recreate Senior commission
        if ($lead->senior_id && $settings->senior_percentage > 0) {
            $seniorAmount = $ticketAmount * $settings->senior_percentage / 100;

            Commission::create([
                'user_id' => $lead->senior_id,
                'lead_id' => $lead->id,
                'type' => 'lead_closed_senior',
                'amount' => $seniorAmount,
                'description' => "Comision actualizada ({$settings->senior_percentage}%): {$lead->company_name}",
                'status' => 'pending',
            ]);
        }
    }

    public function getUserCommissions(User $user, ?string $status = null)
    {
        $query = Commission::where('user_id', $user->id);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getUserTotalPending(User $user): float
    {
        return Commission::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');
    }

    public function getUserTotalPaid(User $user): float
    {
        return Commission::where('user_id', $user->id)
            ->where('status', 'paid')
            ->sum('amount');
    }
}
