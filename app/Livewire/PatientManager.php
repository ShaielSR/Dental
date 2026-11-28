<?php

namespace App\Livewire;

use App\Models\Patient;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pacientes')]
class PatientManager extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $search = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:patients,email',
            'phone' => ['nullable', 'regex:/^[0-9+\-\s]{7,20}$/'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Escribe un correo válido.',
            'email.unique' => 'Ya existe un paciente con ese correo.',
            'phone.regex' => 'El teléfono solo puede tener números, espacios, + o guiones (7 a 20 caracteres).',
        ];
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['phone'] = $data['phone'] ?: null;

        Patient::create($data);

        $this->reset(['name', 'email', 'phone']);
        session()->flash('status', 'Paciente registrado correctamente.');
    }

    public function delete(int $id): void
    {
        $patient = Patient::withCount('appointments')->findOrFail($id);

        if ($patient->appointments_count > 0) {
            session()->flash('error', 'No se puede eliminar un paciente que tiene citas registradas.');

            return;
        }

        $patient->delete();
        session()->flash('status', 'Paciente eliminado.');
    }

    public function render()
    {
        $patients = Patient::query()
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%' . $this->search . '%'))
            ->orderBy('name')
            ->get();

        return view('livewire.patient-manager', ['patients' => $patients]);
    }
}
