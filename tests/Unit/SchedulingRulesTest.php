<?php

use App\Services\SchedulingRules;
use Carbon\Carbon;

// 2026-12-07 es lunes; 2026-12-12 es sábado.
it('acepta horarios dentro de la jornada', function (string $inicio, string $fin) {
    expect(SchedulingRules::isWithinWorkingHours(Carbon::parse($inicio), Carbon::parse($fin)))->toBeTrue();
})->with([
    'apertura' => ['2026-12-07 09:00', '2026-12-07 09:30'],
    'a mediodía' => ['2026-12-07 12:00', '2026-12-07 13:00'],
    'justo al cierre' => ['2026-12-07 17:30', '2026-12-07 18:00'],
]);

it('rechaza horarios fuera de la jornada o inválidos', function (string $inicio, string $fin) {
    expect(SchedulingRules::isWithinWorkingHours(Carbon::parse($inicio), Carbon::parse($fin)))->toBeFalse();
})->with([
    'antes de abrir' => ['2026-12-07 08:30', '2026-12-07 09:00'],
    'termina después del cierre' => ['2026-12-07 17:45', '2026-12-07 18:15'],
    'sábado' => ['2026-12-12 10:00', '2026-12-12 10:30'],
    'fin antes del inicio' => ['2026-12-07 10:30', '2026-12-07 10:00'],
    'cruza de día' => ['2026-12-07 17:30', '2026-12-08 09:30'],
]);

it('valida la duración de la cita', function (int $minutos, bool $esperado) {
    expect(SchedulingRules::isValidDuration($minutos))->toBe($esperado);
})->with([
    [10, false],
    [15, true],
    [60, true],
    [120, true],
    [121, false],
]);
