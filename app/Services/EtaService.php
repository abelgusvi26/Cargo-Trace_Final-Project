<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class EtaService
{
    /**
     * Compare estimated arrival with expected arrival and calculate delay.
     * Slide 8:
     * - Bandingkan estimated arrival dengan expected arrival.
     * - Hitung durasi keterlambatan.
     * - Tetapkan threshold delay: 0-6 jam: LOW; >6-24 jam: MEDIUM; >24 jam: HIGH.
     * - Tampilkan alasan dan nilai yang digunakan.
     *
     * @param Shipment $shipment
     * @param CarbonInterface|null $estimatedArrival
     * @return array
     */
    public function calculateDelay(Shipment $shipment, ?CarbonInterface $estimatedArrival = null): array
    {
        $expected = $shipment->expected_arrival;
        $estimated = $estimatedArrival ?? $shipment->estimated_arrival ?? $shipment->expected_arrival;

        if (!$expected || !$estimated) {
            return [
                'status' => 'ON_TIME',
                'severity' => null,
                'duration_minutes' => 0,
                'reason' => 'Schedule details pending confirmation.',
            ];
        }

        $expectedCarbon = Carbon::parse($expected);
        $estimatedCarbon = Carbon::parse($estimated);

        // Difference in minutes (positive if estimated > expected, meaning delayed)
        $diffMinutes = (int) $expectedCarbon->diffInMinutes($estimatedCarbon, false);
        $thresholdHours = config('cargotrace.delay_threshold_hours', 12);
        $lowMaxHours = config('cargotrace.delay_severity_thresholds.low_max_hours', 6);
        $mediumMaxHours = config('cargotrace.delay_severity_thresholds.medium_max_hours', 24);

        if ($diffMinutes <= 0) {
            // Early or exact on time
            $earlyHours = abs(round($diffMinutes / 60, 1));
            return [
                'status' => $diffMinutes < -60 ? 'EARLY' : 'ON_TIME',
                'severity' => null,
                'duration_minutes' => 0,
                'reason' => $diffMinutes < -60
                    ? "Estimated arrival is {$earlyHours} hours ahead of expected schedule."
                    : 'Shipment is operating on schedule.',
            ];
        }

        $delayHours = round($diffMinutes / 60, 1);

        // Determine severity based on Slide 8 deterministic rules
        if ($delayHours <= $lowMaxHours) {
            $severity = 'LOW';
        } elseif ($delayHours <= $mediumMaxHours) {
            $severity = 'MEDIUM';
        } else {
            $severity = 'HIGH';
        }

        $reason = sprintf(
            'Estimated arrival (%s) exceeds expected arrival (%s) by %.1f hours (Delay severity: %s, threshold: %dh).',
            $estimatedCarbon->format('Y-m-d H:i'),
            $expectedCarbon->format('Y-m-d H:i'),
            $delayHours,
            $severity,
            $thresholdHours
        );

        return [
            'status' => 'DELAYED',
            'severity' => $severity,
            'duration_minutes' => $diffMinutes,
            'reason' => $reason,
        ];
    }
}
