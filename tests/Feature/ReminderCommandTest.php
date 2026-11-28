<?php

use App\Mail\AppointmentReminder;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Carbon::setTestNow('2026-12-07 08:00:00');
    Mail::fake();
});

afterEach(fn () => Carbon::setTestNow());

function citaEn($inicio, array $extra = []): Appointment
{
    return Appointment::factory()->create(array_merge([
        'starts_at' => $inicio,
        'ends_at' => $inicio->copy()->addMinutes(30),
    ], $extra));
}

it('envía recordatorio solo a citas programadas de las próximas 24 horas', function () {
    $proxima = citaEn(now()->addHours(5));
    citaEn(now()->addDays(3));
    citaEn(now()->addHours(6), ['status' => Appointment::CANCELADA]);

    $this->artisan('citas:enviar-recordatorios')->assertSuccessful();

    Mail::assertSent(AppointmentReminder::class, 1);
    Mail::assertSent(AppointmentReminder::class, fn ($mail) => $mail->hasTo($proxima->patient->email));
    expect($proxima->fresh()->reminder_sent_at)->not->toBeNull();
});

it('no envía el mismo recordatorio dos veces', function () {
    citaEn(now()->addHours(5));

    $this->artisan('citas:enviar-recordatorios');
    $this->artisan('citas:enviar-recordatorios');

    Mail::assertSent(AppointmentReminder::class, 1);
});
