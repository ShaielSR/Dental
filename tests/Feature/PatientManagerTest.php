<?php

use App\Livewire\PatientManager;
use App\Models\Appointment;
use App\Models\Patient;
use Livewire\Livewire;

it('registra un paciente', function () {
    Livewire::test(PatientManager::class)
        ->set('name', 'María López')
        ->set('email', 'maria@example.com')
        ->set('phone', '998 123 4567')
        ->call('save')
        ->assertHasNoErrors();

    expect(Patient::where('email', 'maria@example.com')->exists())->toBeTrue();
});

it('valida correo y teléfono', function () {
    Livewire::test(PatientManager::class)
        ->set('name', 'Sin Correo')
        ->set('email', 'no-es-correo')
        ->set('phone', 'abc')
        ->call('save')
        ->assertHasErrors(['email', 'phone']);
});

it('no permite correos duplicados', function () {
    Patient::factory()->create(['email' => 'dup@example.com']);

    Livewire::test(PatientManager::class)
        ->set('name', 'Otro')
        ->set('email', 'dup@example.com')
        ->call('save')
        ->assertHasErrors(['email']);
});

it('busca pacientes por nombre', function () {
    Patient::factory()->create(['name' => 'Zoila Ramos']);
    Patient::factory()->create(['name' => 'Pedro Cruz']);

    Livewire::test(PatientManager::class)
        ->set('search', 'Zoila')
        ->assertSee('Zoila Ramos')
        ->assertDontSee('Pedro Cruz');
});

it('elimina un paciente sin citas', function () {
    $paciente = Patient::factory()->create();

    Livewire::test(PatientManager::class)->call('delete', $paciente->id);

    expect(Patient::count())->toBe(0);
});

it('no elimina un paciente con citas', function () {
    $cita = Appointment::factory()->create();

    Livewire::test(PatientManager::class)->call('delete', $cita->patient_id);

    expect(Patient::count())->toBe(1);
});
