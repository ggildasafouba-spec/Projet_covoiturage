<?php

use PHPUnit\Framework\TestCase;

final class TripTest extends TestCase
{
    public function testValidationFailsWhenDepartureEqualsArrival(): void
    {
        require_once __DIR__ . '/../app/Models/Trip.php';

        $trip = new Trip();

        $errors = $trip->validateTrip([
            'departure_agency_id' => 1,
            'arrival_agency_id' => 1,
            'departure_datetime' => '2026-03-25 08:00:00',
            'arrival_datetime' => '2026-03-25 12:00:00',
            'total_places' => 4,
            'user_id' => 1
        ]);

        $this->assertNotEmpty($errors);
    }
}