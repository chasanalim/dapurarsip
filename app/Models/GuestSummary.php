<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestSummary extends Model
{
    public static function daily()
    {
        $member  = MemberGuesses::getDailySummary();
        $group   = GroupGuesses::getDailySummary();

        $total = $member->total + $group->total;
        $total_last = $member->total_last_period + $group->total_last_period;

        $increase_count = $total - $total_last;
        $increase_percentage = $total_last > 0
            ? round(($increase_count / $total_last) * 100, 1)
            : 0;

        return (object)[
            'total' => $total,
            'total_last_period' => $total_last,
            'increase_count' => $increase_count,
            'increase_percentage' => $increase_percentage
        ];
    }

    public static function monthly()
    {
        $member  = MemberGuesses::getMonthlySummary();
        $group   = GroupGuesses::getMonthlySummary();

        $total = $member->total + $group->total;
        $total_last = $member->total_last_period + $group->total_last_period;

        $increase_count = $total - $total_last;
        $increase_percentage = $total_last > 0
            ? round(($increase_count / $total_last) * 100, 1)
            : 0;

        return (object)[
            'total' => $total,
            'total_last_period' => $total_last,
            'increase_count' => $increase_count,
            'increase_percentage' => $increase_percentage
        ];
    }

    public static function yearly()
    {
        $member  = MemberGuesses::getYearlySummary();
        $group   = GroupGuesses::getYearlySummary();

        $total = $member->total + $group->total;
        $total_last = $member->total_last_period + $group->total_last_period;

        $increase_count = $total - $total_last;
        $increase_percentage = $total_last > 0
            ? round(($increase_count / $total_last) * 100, 1)
            : 0;

        return (object)[
            'total' => $total,
            'total_last_period' => $total_last,
            'increase_count' => $increase_count,
            'increase_percentage' => $increase_percentage
        ];
    }

}
