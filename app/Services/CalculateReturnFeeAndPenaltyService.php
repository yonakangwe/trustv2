<?php

namespace App\Services;

use Carbon\Carbon;

class CalculateReturnFeeAndPenaltyService
{
    /**
     * Calculate outstanding T-15 return fees and penalties.
     *
     * @param  string|Carbon  $lastPayment   Last paid return date (YYYY-MM-DD or Carbon)
     * @param  int            $numTrustees   Active trustees (penalty is per trustee)
     * @param  Carbon|null    $today         Optional override for “now” (for tests)
     * @return array{
     *     status:string,
     *     fee:int,
     *     penalty:int,
     *     total_bill:int,
     *     total_years_due:int,
     *     total_months_penalty:int,
     *     penalty_start_date:string|null
     * }
     */
    static function Ocalculate($lastPayment, int $numTrustees, ?Carbon $today = null): array
    {
        $fmt  = 'Y-m-d';
        $now  = $today ? $today->copy()->startOfDay() : Carbon::today();
        $last = $lastPayment instanceof Carbon
            ? $lastPayment->copy()->startOfDay()
            : Carbon::parse($lastPayment)->startOfDay();

        // ------------------------------------------------------------------
        $fee                 = 0;
        $penalty             = 0;
        $yearsDue            = 0;
        $penaltyMonths       = 0;
        $penaltyStartDateStr = null;

        $dueDate   = $last->copy()->addYear();          // first return due
        $graceUsed = false;
        $penaltyStart = null;

        /* -------- 1. accumulate unpaid annual-return fees ---------------- */
        while ($dueDate <= $now) {
            $y = (int) $dueDate->format('Y');
            $m = (int) $dueDate->format('n');           // 1-12

            // fee band
            if ($y < 2016 || ($y === 2016 && $m < 7)) {
                $fee += 10_000;
            } elseif (($y === 2016 && $m >= 7) || $y < 2023 || ($y === 2023 && $m <= 6)) {
                $fee += 50_000;
            } else {
                $fee += 100_000;
            }

            $yearsDue++;

            // grace window: 1 month after each due date
            if (!$graceUsed) {
                $graceEnds = $dueDate->copy()->addMonth();
                if ($now >= $graceEnds) {
                    $penaltyStart        = $graceEnds;
                    $penaltyStartDateStr = $graceEnds->format($fmt);
                    $graceUsed           = true;
                }
            }

            $dueDate->addYear();                       // next anniversary
        }

        /* -------- 2. penalties month-by-month ---------------------------- */
        if ($graceUsed) {
            for ($ptr = $penaltyStart; $ptr <= $now; $ptr->addMonth()) {
                $y = (int) $ptr->format('Y');
                $m = (int) $ptr->format('n');

                $rate = ($y > 2023 || ($y === 2023 && $m > 6)) ? 10_000 : 1_000;

                $penalty += $rate * $numTrustees;
                $penaltyMonths++;
            }
        }

        /* -------- 3. assemble result ------------------------------------ */
        $status = $graceUsed
            ? "Fee and penalty applied — grace period ended on {$penaltyStartDateStr}"
            : 'Fee applied, within grace period';

        return [
            'status'               => $status,
            'fee'                  => $fee,
            'penalty'              => $penalty,
            'total_bill'           => $fee + $penalty,
            'total_years_due'      => $yearsDue,
            'total_months_penalty' => $penaltyMonths,
            'penalty_start_date'   => $penaltyStartDateStr,
        ];
    }



static function Ncalculate($lastPayment, int $numTrustees, ?Carbon $today = null): array
{
    $fmt  = 'Y-m-d';
    $now  = $today ? $today->copy()->startOfDay() : Carbon::today();
    $last = $lastPayment instanceof Carbon
        ? $lastPayment->copy()->startOfDay()
        : Carbon::parse($lastPayment)->startOfDay();

    $fee           = 0;
    $penalty       = 0;
    $yearsDue      = 0;
    $penaltyMonths = 0;
    $penaltyStartDateStr = null;

    $lastYear    = (int) $last->format('Y');
    $currentYear = (int) $now->format('Y');

    if ($lastYear > $currentYear) {
        // Last payment is in the future — no fees
        return [
            'status'               => 'No fees — last payment is in the future',
            'fee'                  => 0,
            'penalty'              => 0,
            'total_bill'           => 0,
            'total_years_due'      => 0,
            'total_months_penalty' => 0,
            'penalty_start_date'   => null,
        ];
    }

    if ($lastYear < $currentYear) {
        // Cap at same month/day in current year
        $endDate = $last->copy()->year($currentYear);
    } else {
        // Same year → calculate up to lastPayment + 1 year
        $endDate = $last->copy()->addYear();
    }

    // If endDate is in the future, cap at today
    if ($endDate > $now) {
        $endDate = $now->copy();
    }

    // ---------------- Fee calculation ----------------
    $dueDate = $last->copy();

    // Loop while dueDate is strictly less than endDate
    while ($dueDate < $endDate) {
        $y = (int) $dueDate->format('Y');
        $m = (int) $dueDate->format('n');

        if ($y < 2016 || ($y === 2016 && $m < 7)) {
            $fee += 10_000;
        } elseif (($y === 2016 && $m >= 7) || $y < 2023 || ($y === 2023 && $m <= 6)) {
            $fee += 50_000;
        } else {
            $fee += 100_000;
        }

        $yearsDue++;
        $dueDate->addYear();
    }

    // ---------------- Penalty calculation ----------------
    $penaltyStart = $last->copy()->addMonth()->startOfDay(); // 1-month grace period start
    $penaltyStartDateStr = $penaltyStart->format($fmt);

    $penaltyEnd = $now->copy()->min($endDate)->startOfDay();

    if ($penaltyEnd >= $penaltyStart) {
        // Calculate months difference ignoring days
        $months = ($penaltyEnd->year - $penaltyStart->year) * 12 + ($penaltyEnd->month - $penaltyStart->month);

        // If day of penaltyEnd >= day of penaltyStart, count current month fully
        if ($penaltyEnd->day >= $penaltyStart->day) {
            $months += 1;
        }

        $penaltyMonths = $months;

        // Calculate penalty total
        for ($i = 0; $i < $penaltyMonths; $i++) {
            // Calculate year and month for each penalty month
            $monthDate = $penaltyStart->copy()->addMonths($i);
            $y = (int) $monthDate->format('Y');
            $m = (int) $monthDate->format('n');

            $rate = ($y > 2023 || ($y === 2023 && $m > 6)) ? 10_000 : 1_000;
            $penalty += $rate * $numTrustees;
        }
    } else {
        // Still in grace period, no penalty
        $penaltyStartDateStr = null;
    }

    $status = $penaltyStartDateStr
        ? "Fee and penalty applied — grace period ended on {$penaltyStartDateStr}"
        : 'Fee applied, within grace period';

    return [
        'status'               => $status,
        'fee'                  => $fee,
        'penalty'              => $penalty,
        'total_bill'           => $fee + $penalty,
        'total_years_due'      => $yearsDue,
        'total_months_penalty' => $penaltyMonths,
        'penalty_start_date'   => $penaltyStartDateStr,
    ];
}


    /**
     * Count the number of full months **exceeding a 1-month grace period**
     * starting exactly from the last payment date.
     *
     * @param  string|Carbon  $lastPayment   e.g. "2023-07-01"
     * @param  Carbon|null    $today         (optional) override for testing
     * @return int                           full months late (after grace)
     */

    static function monthsLateAfterOneMonthGrace($lastPayment, ?Carbon $today = null): int
    {
        $today = $today ? $today->copy()->startOfDay() : Carbon::today();

        $lastPaid = $lastPayment instanceof Carbon
            ? $lastPayment->copy()->startOfDay()
            : Carbon::parse($lastPayment)->startOfDay();

        $graceEnds = $lastPaid->copy()->addMonth(); // +1 month grace

        if ($today < $graceEnds) {
            return 0;
        }

        // Include current month if today is beyond graceEnds
        return $graceEnds->diffInMonths($today) + 1;
    }

    public static function calculatePenaltyPerRegulationsForOtherService($lastPayment, int $numTrustees, ?Carbon $today = null): int
    {
        // 1  Normalise to midnight
        $now  = $today ? $today->copy()->startOfDay() : Carbon::today();
        $last = $lastPayment instanceof Carbon
            ? $lastPayment->copy()->startOfDay()
            : Carbon::parse($lastPayment)->startOfDay();

        // 2  Penalty starts one month after last payment
        $penaltyStart = $last->copy()->addMonth();        // grace window = 1 month

        if ($now->lt($penaltyStart)) {                    // still in grace period
            return 0;
        }

        // 3  Count months in each tariff band
        $cutOff      = Carbon::create(2023, 7, 1)->startOfDay();
        $totalMonths = $penaltyStart->diffInMonths($now) + 1;   // inclusive

        $monthsOldRate = $penaltyStart->lt($cutOff)
            ? min($penaltyStart->diffInMonths($cutOff), $totalMonths)
            : 0;

        $monthsNewRate = $totalMonths - $monthsOldRate;

        // 4  Compute final penalty
        return ($monthsOldRate * 1_000 + $monthsNewRate * 10_000) * $numTrustees;
    }





}
