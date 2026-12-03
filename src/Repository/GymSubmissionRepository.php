<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\GymSubmission;
use PDO;
use Throwable;

final class GymSubmissionRepository
{
    public function __construct(private PDO $database)
    {
    }

    public function create(GymSubmission $submission): int
    {
        $this->database->beginTransaction();

        try {
            $statement = $this->database->prepare(
                'INSERT INTO gyms (
                    user_id,
                    status,
                    name,
                    address,
                    city,
                    postal_code,
                    facility_type,
                    floor_area_sqm,
                    member_capacity,
                    submitter_role,
                    bench_count,
                    monolift_count,
                    deadlift_platform_count,
                    texas_power_bar_count,
                    eleiko_bar_count,
                    deadlift_specialty_bar_count,
                    kabuki_bar_count,
                    calibrated_brands,
                    calibrated_weight_kg,
                    scale_tolerance,
                    reverse_hyper_count,
                    belt_squat_count,
                    ghd_count,
                    dumbbell_peak_kg,
                    chalk_protocol,
                    deadlift_policy
                ) VALUES (
                    :user_id,
                    :status,
                    :name,
                    :address,
                    :city,
                    :postal_code,
                    :facility_type,
                    :floor_area_sqm,
                    :member_capacity,
                    :submitter_role,
                    :bench_count,
                    :monolift_count,
                    :deadlift_platform_count,
                    :texas_power_bar_count,
                    :eleiko_bar_count,
                    :deadlift_specialty_bar_count,
                    :kabuki_bar_count,
                    CAST(:calibrated_brands AS JSONB),
                    :calibrated_weight_kg,
                    :scale_tolerance,
                    :reverse_hyper_count,
                    :belt_squat_count,
                    :ghd_count,
                    :dumbbell_peak_kg,
                    CAST(:chalk_protocol AS JSONB),
                    CAST(:deadlift_policy AS JSONB)
                )
                RETURNING id',
            );

            $statement->execute([
                'user_id' => $submission->userId,
                'status' => $submission->status,
                'name' => $submission->name,
                'address' => $submission->address,
                'city' => $submission->city,
                'postal_code' => $submission->postalCode,
                'facility_type' => $submission->facilityType,
                'floor_area_sqm' => $submission->floorAreaSqm,
                'member_capacity' => $submission->memberCapacity,
                'submitter_role' => $submission->submitterRole,
                'bench_count' => $submission->benchCount,
                'monolift_count' => $submission->monoliftCount,
                'deadlift_platform_count' => $submission->deadliftPlatformCount,
                'texas_power_bar_count' => $submission->texasPowerBarCount,
                'eleiko_bar_count' => $submission->eleikoBarCount,
                'deadlift_specialty_bar_count' => $submission->deadliftSpecialtyBarCount,
                'kabuki_bar_count' => $submission->kabukiBarCount,
                'calibrated_brands' => $this->encodeList($submission->calibratedBrands),
                'calibrated_weight_kg' => $submission->calibratedWeightKg,
                'scale_tolerance' => $submission->scaleTolerance,
                'reverse_hyper_count' => $submission->reverseHyperCount,
                'belt_squat_count' => $submission->beltSquatCount,
                'ghd_count' => $submission->ghdCount,
                'dumbbell_peak_kg' => $submission->dumbbellPeakKg,
                'chalk_protocol' => $this->encodeList($submission->chalkProtocol),
                'deadlift_policy' => $this->encodeList($submission->deadliftPolicy),
            ]);

            $gymId = (int) $statement->fetchColumn();
            if ($submission->machines !== []) {
                $machineStatement = $this->database->prepare(
                    'INSERT INTO gym_machines (
                        gym_id,
                        machine_name,
                        machine_count,
                        max_weight_kg,
                        position
                    ) VALUES (
                        :gym_id,
                        :machine_name,
                        :machine_count,
                        :max_weight_kg,
                        :position
                    )',
                );

                foreach ($submission->machines as $position => $machine) {
                    $machineStatement->bindValue(':gym_id', $gymId, PDO::PARAM_INT);
                    $machineStatement->bindValue(':machine_name', $machine['name'], PDO::PARAM_STR);
                    $machineStatement->bindValue(
                        ':machine_count',
                        $machine['count'],
                        $machine['count'] === null ? PDO::PARAM_NULL : PDO::PARAM_INT,
                    );
                    $machineStatement->bindValue(
                        ':max_weight_kg',
                        $machine['max_weight_kg'],
                        $machine['max_weight_kg'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR,
                    );
                    $machineStatement->bindValue(':position', $position, PDO::PARAM_INT);
                    $machineStatement->execute();
                }
            }

            $this->database->commit();

            return $gymId;
        } catch (Throwable $exception) {
            if ($this->database->inTransaction()) {
                $this->database->rollBack();
            }

            throw $exception;
        }
    }

    public function exists(string $name, string $address, string $city, string $postalCode): bool
    {
        $statement = $this->database->prepare(
            'SELECT 1 FROM gyms
            WHERE status = \'pending\'
                AND LOWER(name) = LOWER(:name)
                AND LOWER(address) = LOWER(:address)
                AND LOWER(city) = LOWER(:city)
                AND LOWER(postal_code) = LOWER(:postal_code)
            LIMIT 1',
        );

        $statement->execute([
            'name' => $name,
            'address' => $address,
            'city' => $city,
            'postal_code' => $postalCode,
        ]);

        return $statement->fetchColumn() !== false;
    }

    public function countSubmitted(): int
    {
        $statement = $this->database->query(
            'SELECT COUNT(*) FROM gyms WHERE status = \'pending\'',
        );

        return (int) $statement->fetchColumn();
    }

    /**
     * @param list<string> $values
     */
    private function encodeList(array $values): string
    {
        return json_encode(array_values($values), JSON_THROW_ON_ERROR);
    }
}
