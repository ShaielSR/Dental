<?php

use App\Livewire\AppointmentManager;
use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Patient;
use Carbon\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    Carbon::setTestNow('2026-12-07 08:00:00');
    $this->patient = Patient::factory()->create();
    $this->dentist = Dentist::factory()->create();
});

afterEach(fn () => Carbon::setTestNow());

function llenarFormulario($componente, $patient, $dentist, string $hora)
{
    return $componente
        ->set('patient_id', (string) $patient->id)
        ->set('dentist_id', (string) $dentist->id)
        ->set('date', '2026-12-08')
        ->set('time', $hora)
        ->set('duration', '30');
}

it('muestra la pantalla de citas y redirige la raíz', function () {
    $this->get('/')->assertRedirect('/citas');
    $this->get('/citas')->assertOk()->assertSee('Agenda de citas');
});

it('agenda una cita desde el formulario', function () {
    llenarFormulario(Livewire::test(AppointmentManager::class), $this->patient, $this->dentist, '10:00')
        ->call('save')
        ->assertHasNoErrors();

    expect(Appointment::count())->toBe(1);
});

it('muestra un error cuando la cita se empalma', function () {
    $otro = Patient::factory()->create();
    llenarFormulario(Livewire::test(AppointmentManager::class), $this->patient, $this->dentist, '10:00')->call('save');

    llenarFormulario(Livewire::test(AppointmentManager::class), $otro, $this->dentist, '10:15')
        ->call('save')
        ->assertHasErrors(['time']);

    expect(Appointment::count())->toBe(1);
});

it('valida los campos obligatorios', function () {
    Livewire::test(AppointmentManager::class)
        ->call('save')
        ->assertHasErrors(['patient_id', 'dentist_id', 'time']);
});

it('cancela una cita', function () {
    $cita = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'dentist_id' => $this->dentist->id,
    ]);

    Livewire::test(AppointmentManager::class)->call('cancel', $cita->id);

    expect($cita->fresh()->status)->toBe(Appointment::CANCELADA);
});
