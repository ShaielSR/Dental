<?php

namespace App\Services;

use Carbon\CarbonInterface;

/**
 * Reglas puras de horario del consultorio (sin base de datos, fáciles de probar).
 * Horario: lunes a viernes, 09:00 a 18:00.
 */
class SchedulingRules
{
    public const OPEN_HOUR = 9;
    public const CLOSE_HOUR = 18;
    public const MAX_MINUTES = 120;

    public static function isWithinWorkingHours(CarbonInterface $start, CarbonInterface $end): bool
    {
        if (! $end->greaterThan($start) || ! $start->isSameDay($end) || ! $start->isWeekday()) {
            return false;
        }

        $open = $start->copy()->setTime(self::OPEN_HOUR, 0);
        $close = $start->copy()->setTime(self::CLOSE_HOUR, 0);

        return $start->greaterThanOrEqualTo($open) && $end->lessThanOrEqualTo($close);
    }

    public static function isValidDuration(int $minutes): bool
    {
        return $minutes >= 15 && $minutes <= self::MAX_MINUTES;
    }
}
