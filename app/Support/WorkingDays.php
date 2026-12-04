<?php

namespace App\Support;

use App\Models\Leave;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class WorkingDays
{
    public static function between(CarbonInterface $from, CarbonInterface $to): int
    {
        $days = 0;

        for ($day = $from->copy()->startOfDay(); $day->lte($to); $day = $day->addDay()) {
            if ($day->isWeekday()) {
                $days++;
            }
        }

        return $days;
    }

    /**
     * Weekdays of leave falling inside the period.
     *
     * @param  Collection<int, Leave>  $leaves
     */
    public static function onLeave(Collection $leaves, CarbonInterface $from, CarbonInterface $to): int
    {
        return $leaves->sum(function (Leave $leave) use ($from, $to): int {
            $start = $leave->starts_on->max($from);
            $end = $leave->ends_on->min($to);

            return $start->lte($end) ? self::between($start, $end) : 0;
        });
    }
}
