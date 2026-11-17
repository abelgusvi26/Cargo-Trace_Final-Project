<?php

namespace Tests\Unit;

use App\Models\Shipment;
use App\Services\EtaService;
use Carbon\Carbon;
use Tests\TestCase;

class EtaServiceTest extends TestCase
{
    protected EtaService $etaService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->etaService = new EtaService();
    }

    public function test_shipment_is_on_time_when_estimated_equals_expected(): void
    {
        $expected = Carbon::parse('2026-11-20 12:00:00');
        $estimated = Carbon::parse('2026-11-20 12:00:00');

        $shipment = new Shipment([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $result = $this->etaService->calculateDelay($shipment);

        $this->assertEquals('ON_TIME', $result['status']);
        $this->assertNull($result['severity']);
        $this->assertEquals(0, $result['duration_minutes']);
    }

    public function test_delay_rule_low_severity_between_zero_and_six_hours(): void
    {
        $expected = Carbon::parse('2026-11-20 12:00:00');
        $estimated = Carbon::parse('2026-11-20 15:30:00'); // 3.5 hours late

        $shipment = new Shipment([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $result = $this->etaService->calculateDelay($shipment);

        $this->assertEquals('DELAYED', $result['status']);
        $this->assertEquals('LOW', $result['severity']);
        $this->assertEquals(210, $result['duration_minutes']);
    }

    public function test_delay_rule_medium_severity_between_six_and_twenty_four_hours(): void
    {
        $expected = Carbon::parse('2026-11-20 12:00:00');
        $estimated = Carbon::parse('2026-11-21 04:00:00'); // 16 hours late

        $shipment = new Shipment([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $result = $this->etaService->calculateDelay($shipment);

        $this->assertEquals('DELAYED', $result['status']);
        $this->assertEquals('MEDIUM', $result['severity']);
        $this->assertEquals(960, $result['duration_minutes']);
    }

    public function test_delay_rule_high_severity_over_twenty_four_hours(): void
    {
        $expected = Carbon::parse('2026-11-20 12:00:00');
        $estimated = Carbon::parse('2026-11-22 00:00:00'); // 36 hours late

        $shipment = new Shipment([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $result = $this->etaService->calculateDelay($shipment);

        $this->assertEquals('DELAYED', $result['status']);
        $this->assertEquals('HIGH', $result['severity']);
        $this->assertEquals(2160, $result['duration_minutes']);
    }
}
