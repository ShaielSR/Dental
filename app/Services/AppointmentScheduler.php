<?php

namespace App\Services;

use App\Exceptions\SchedulingException;
use App\Models\Appointment;
use App\Models\Dentist;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AppointmentScheduler
{
    /**
     * Agenda una cita garantizando que no haya empalmes para el odontólogo ni para el paciente.
     *
     * @throws SchedulingException
     */
    public function book(
        int $patientId,
        int $dentistId,
        CarbonInterface $start,
        int $minutes,
        ?string $reason = null,
    ): Appointment {
        if (! SchedulingRules::isValidDuration($minutes)) {
            throw new SchedulingException('La duración de la cita no es válida.');
        }

        $end = $start->copy()->addMinutes($minutes);

        if ($start->isPast()) {
            throw new SchedulingException('No es posible agendar citas en el pasado.');
        }

        if (! SchedulingRules::isWithinWorkingHours($start, $end)) {
            throw new SchedulingException('La cita debe estar dentro del horario de atención (lunes a viernes, 09:00 a 18:00).');
        }

        return DB::transaction(function () use ($patientId, $dentistId, $start, $end, $reason) {
            // Bloqueo de la fila del odontólogo: evita que dos solicitudes simultáneas tomen el mismo horario.
            Dentist::whereKey($dentistId)->lockForUpdate()->firstOrFail();

            if ($this->overlapping(Appointment::where('dentist_id', $dentistId), $start, $end)->exists()) {
                throw new SchedulingException('El odontólogo ya tiene una cita que se empalma con ese horario.');
            }

            if ($this->overlapping(Appointment::where('patient_id', $patientId), $start, $end)->exists()) {
                throw new SchedulingException('El paciente ya tiene una cita que se empalma con ese horario.');
            }

            return Appointment::create([
                'patient_id' => $patientId,
                'dentist_id' => $dentistId,
                'starts_at' => $start,
                'ends_at' => $end,
                'status' => Appointment::PROGRAMADA,
                'reason' => $reason,
            ]);
        });
    }

    public function cancel(Appointment $appointment): void
    {
        $appointment->update(['status' => Appointment::CANCELADA]);
    }

    /** Dos intervalos se empalman si inicio_A < fin_B y fin_A > inicio_B (citas contiguas no se empalman). */
    private function overlapping(Builder $query, CarbonInterface $start, CarbonInterface $end): Builder
    {
        return $query
            ->where('status', '!=', Appointment::CANCELADA)
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start);
    }
}
