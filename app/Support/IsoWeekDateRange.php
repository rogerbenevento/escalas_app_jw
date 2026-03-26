<?php

namespace App\Support;

use Carbon\Carbon;

final class IsoWeekDateRange
{
    /**
     * @return array{0: Carbon, 1: Carbon} Segunda e domingo (ISO) da semana.
     */
    public static function bounds(int $isoYear, int $isoWeek): array
    {
        $start = (new Carbon())->setISODate($isoYear, $isoWeek, 1)->startOfDay();
        $end = (clone $start)->addDays(6)->startOfDay();

        return [$start, $end];
    }

    public static function label(int $isoYear, int $isoWeek): string
    {
        [$start, $end] = self::bounds($isoYear, $isoWeek);

        return $start->format('d/m/Y').' a '.$end->format('d/m/Y');
    }
}
