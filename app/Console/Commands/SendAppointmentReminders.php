<?php

namespace App\Console\Commands;

use App\Mail\AppointmentReminder;
use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendAppointmentReminders extends Command
{
    protected $signature = 'citas:enviar-recordatorios';

    protected $description = 'Envía por correo el recordatorio de las citas programadas en las próximas 24 horas';

    public function handle(): int
    {
        $appointments = Appointment::with(['patient', 'dentist'])
            ->where('status', Appointment::PROGRAMADA)
            ->whereNull('reminder_sent_at')
            ->whereBetween('starts_at', [now(), now()->addDay()])
            ->get();

        foreach ($appointments as $appointment) {
            Mail::to($appointment->patient->email)->send(new AppointmentReminder($appointment));
            $appointment->update(['reminder_sent_at' => now()]);
        }

        $this->info("Recordatorios enviados: {$appointments->count()}");

        return self::SUCCESS;
    }
}
