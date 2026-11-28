<?php

use App\Exceptions\SchedulingException;
use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Patient;
use App\Services\AppointmentScheduler;
use Carbon\Carbon;

beforeEach(function () {
    Carbon::setTestNow('2026-12-07 08:00:00'); // lunes
    $this->scheduler = app(AppointmentScheduler::class);
    $this->dentist = Dentist::factory()->create();
    $this->patient = Patient::factory()->create();
    $this->otherPatient = Patient::factory()->create();
});

afterEach(fn () => Carbon::setTestNow());

function reservar($test, $patient, $dentist, string $inicio, int $min = 30)
{
    return $test->scheduler->book($patient->id, $dentist->id, Carbon::parse($inicio), $min, 'Revisión');
}

it('agenda una cita válida', function () {
    $cita = reservar($this, $this->patient, $this->dentist, '2026-12-08 10:00');

    expect($cita->status)->toBe(Appointment::PROGRAMADA)
        ->and($cita->ends_at->format('H:i'))->toBe('10:30');
});

it('rechaza una cita en el mismo horario con el mismo odontólogo', function () {
    reservar($this, $this->patient, $this->dentist, '2026-12-08 10:00');

    expect(fn () => reservar($this, $this->otherPatient, $this->dentist, '2026-12-08 10:00'))
        ->toThrow(SchedulingException::class, 'empalma');
});

it('rechaza un empalme parcial', function () {
    reservar($this, $this->patient, $this->dentist, '2026-12-08 10:00');

    expect(fn () => reservar($this, $this->otherPatient, $this->dentist, '2026-12-08 10:15'))
        ->toThrow(SchedulingException::class);
});

it('permite citas contiguas', function () {
    reservar($this, $this->patient, $this->dentist, '2026-12-08 10:00');
    $segunda = reservar($this, $this->otherPatient, $this->dentist, '2026-12-08 10:30');

    expect($segunda->exists)->toBeTrue()
        ->and(Appointment::count())->toBe(2);
});

it('libera el horario cuando la cita se cancela', function () {
    $cita = reservar($this, $this->patient, $this->dentist, '2026-12-08 10:00');
    $this->scheduler->cancel($cita);

    $nueva = reservar($this, $this->otherPatient, $this->dentist, '2026-12-08 10:00');

    expect($nueva->exists)->toBeTrue();
});

it('permite el mismo horario con otro odontólogo y otro paciente', function () {
    $otroDentista = Dentist::factory()->create();
    reservar($this, $this->patient, $this->dentist, '2026-12-08 10:00');

    $cita = reservar($this, $this->otherPatient, $otroDentista, '2026-12-08 10:00');

    expect($cita->exists)->toBeTrue();
});

it('rechaza que un paciente tenga dos citas simultáneas', function () {
    $otroDentista = Dentist::factory()->create();
    reservar($this, $this->patient, $this->dentist, '2026-12-08 10:00');

    expect(fn () => reservar($this, $this->patient, $otroDentista, '2026-12-08 10:00'))
        ->toThrow(SchedulingException::class, 'paciente');
});

it('rechaza citas fuera del horario de atención', function (string $inicio, int $min) {
    expect(fn () => reservar($this, $this->patient, $this->dentist, $inicio, $min))
        ->toThrow(SchedulingException::class, 'horario de atención');
})->with([
    'antes de abrir' => ['2026-12-08 08:30', 30],
    'termina después del cierre' => ['2026-12-08 17:45', 30],
    'sábado' => ['2026-12-12 10:00', 30],
]);

it('rechaza citas en el pasado', function () {
    expect(fn () => reservar($this, $this->patient, $this->dentist, '2026-12-04 10:00'))
        ->toThrow(SchedulingException::class, 'pasado');
});

it('rechaza duraciones inválidas', function () {
    expect(fn () => reservar($this, $this->patient, $this->dentist, '2026-12-08 10:00', 500))
        ->toThrow(SchedulingException::class, 'duración');
});
