<?php

namespace App\Livewire;

use App\Exceptions\SchedulingException;
use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Patient;
use App\Services\AppointmentScheduler;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Agenda de citas')]
class AppointmentManager extends Component
{
    public string $patient_id = '';
    public string $dentist_id = '';
    public string $date = '';
    public string $time = '';
    public string $duration = '30';
    public string $reason = '';

    public string $filterDentist = '';
    public string $filterDate = '';

    public function mount(): void
    {
        $this->date = now()->toDateString();
        $this->filterDate = now()->toDateString();
    }

    protected function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'dentist_id' => 'required|exists:dentists,id',
            'date' => 'required|date_format:Y-m-d',
            'time' => 'required|date_format:H:i',
            'duration' => 'required|in:30,45,60',
            'reason' => 'nullable|string|max:255',
        ];
    }

    protected function messages(): array
    {
        return [
            'patient_id.required' => 'Selecciona un paciente.',
            'dentist_id.required' => 'Selecciona un odontólogo.',
            'date.required' => 'Selecciona la fecha.',
            'time.required' => 'Selecciona la hora.',
            'time.date_format' => 'La hora no tiene un formato válido.',
        ];
    }

    public function save(AppointmentScheduler $scheduler): void
    {
        $this->validate();

        $start = Carbon::createFromFormat('Y-m-d H:i', $this->date . ' ' . $this->time);

        try {
            $scheduler->book(
                (int) $this->patient_id,
                (int) $this->dentist_id,
                $start,
                (int) $this->duration,
                $this->reason ?: null,
            );
        } catch (SchedulingException $e) {
            $this->addError('time', $e->getMessage());

            return;
        }

        $this->reset(['patient_id', 'dentist_id', 'time', 'reason']);
        $this->filterDate = $this->date;
        session()->flash('status', 'Cita agendada correctamente.');
    }

    public function cancel(int $id, AppointmentScheduler $scheduler): void
    {
        $scheduler->cancel(Appointment::findOrFail($id));
        session()->flash('status', 'Cita cancelada.');
    }

    public function render()
    {
        $appointments = Appointment::with(['patient', 'dentist'])
            ->whereDate('starts_at', $this->filterDate ?: now()->toDateString())
            ->when($this->filterDentist !== '', fn ($q) => $q->where('dentist_id', $this->filterDentist))
            ->orderBy('starts_at')
            ->get();

        return view('livewire.appointment-manager', [
            'appointments' => $appointments,
            'patients' => Patient::orderBy('name')->get(),
            'dentists' => Dentist::orderBy('name')->get(),
        ]);
    }
}
