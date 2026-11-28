<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Patient;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Reportes')]
class Reports extends Component
{
    public function render()
    {
        $byStatus = Appointment::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = $byStatus->sum();
        $cancelled = (int) ($byStatus[Appointment::CANCELADA] ?? 0);

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $perDentist = Dentist::withCount([
            'appointments as month_total' => fn ($q) => $q
                ->whereBetween('starts_at', [$monthStart, $monthEnd])
                ->where('status', '!=', Appointment::CANCELADA),
        ])->orderBy('name')->get();

        return view('livewire.reports', [
            'byStatus' => $byStatus,
            'total' => $total,
            'cancellationRate' => $total > 0 ? round($cancelled / $total * 100, 1) : 0,
            'perDentist' => $perDentist,
            'patientsCount' => Patient::count(),
        ]);
    }
}
