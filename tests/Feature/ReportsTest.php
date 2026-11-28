<?php

use App\Livewire\Reports;
use App\Models\Appointment;
use Livewire\Livewire;

it('calcula la tasa de cancelación', function () {
    Appointment::factory()->create(['status' => Appointment::PROGRAMADA]);
    Appointment::factory()->create(['status' => Appointment::CANCELADA]);

    Livewire::test(Reports::class)
        ->assertOk()
        ->assertSee('50 %');
});

it('muestra la pantalla de reportes sin datos', function () {
    $this->get('/reportes')->assertOk()->assertSee('Reportes')->assertSee('Sin datos');
});
