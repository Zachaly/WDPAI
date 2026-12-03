<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final readonly class GymSubmission
{
    /**
     * @param list<string> $calibratedBrands
     * @param list<string> $chalkProtocol
     * @param list<string> $deadliftPolicy
     * @param list<array{name: string, count: ?int, max_weight_kg: ?float}> $machines
     */
    public function __construct(
        public ?int $id,
        public int $userId,
        public string $status,
        public string $name,
        public string $address,
        public string $city,
        public string $postalCode,
        public array $machines,
        public string $facilityType,
        public int $floorAreaSqm,
        public int $memberCapacity,
        public string $submitterRole,
        public int $benchCount,
        public int $monoliftCount,
        public int $deadliftPlatformCount,
        public int $texasPowerBarCount,
        public int $eleikoBarCount,
        public int $deadliftSpecialtyBarCount,
        public int $kabukiBarCount,
        public array $calibratedBrands,
        public int $calibratedWeightKg,
        public string $scaleTolerance,
        public int $reverseHyperCount,
        public int $beltSquatCount,
        public int $ghdCount,
        public int $dumbbellPeakKg,
        public array $chalkProtocol,
        public array $deadliftPolicy,
        public ?DateTimeImmutable $createdAt = null,
    ) {
    }
}
