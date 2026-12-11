<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Repository\GymSubmissionRepository;

final class DefaultController extends AppController
{
    private const LOREM_IPSUM = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.';

    public function index(): void
    {
        $this->render('home', [
            'pageTitle' => 'IronPulse — Verified Strength Telemetry',
            'pageDescription' => 'Browse community-submitted gym details and equipment inventories on IronPulse.',
            'pageStylesheets' => ['/css/page-components.css'],
            'gymListings' => $this->gymListings(),
        ]);
    }

    /**
     * @return list<array{
     *     name: string,
     *     location: string,
     *     facilityType: string,
     *     description: string,
     *     floorArea: string,
     *     memberCapacity: string,
     *     equipment: list<array{label: string, value: string, note: string}>,
     *     equipmentSummary: string
     * }>
     */
    private function gymListings(): array
    {
        $submissions = (new GymSubmissionRepository(Database::connect()))->findSubmitted();
        if ($submissions === []) {
            return [[
                'name' => self::LOREM_IPSUM,
                'location' => self::LOREM_IPSUM,
                'facilityType' => self::LOREM_IPSUM,
                'description' => self::LOREM_IPSUM,
                'floorArea' => self::LOREM_IPSUM,
                'memberCapacity' => self::LOREM_IPSUM,
                'equipment' => [[
                    'label' => 'Equipment',
                    'value' => self::LOREM_IPSUM,
                    'note' => self::LOREM_IPSUM,
                ]],
                'equipmentSummary' => self::LOREM_IPSUM,
            ]];
        }

        return array_map(
            fn (array $submission): array => $this->buildGymListing($submission),
            $submissions,
        );
    }

    /**
     * @param array{
     *     name: string,
     *     address: string,
     *     city: string,
     *     postal_code: string,
     *     facility_type: string,
     *     floor_area_sqm: int,
     *     member_capacity: int,
     *     bench_count: int,
     *     monolift_count: int,
     *     deadlift_platform_count: int,
     *     texas_power_bar_count: int,
     *     eleiko_bar_count: int,
     *     deadlift_specialty_bar_count: int,
     *     kabuki_bar_count: int,
     *     calibrated_brands: list<string>,
     *     calibrated_weight_kg: int,
     *     reverse_hyper_count: int,
     *     belt_squat_count: int,
     *     ghd_count: int,
     *     dumbbell_peak_kg: int,
     *     machines: list<array{name: string, count: ?int, max_weight_kg: ?float}>
     * } $submission
     * @return array{
     *     name: string,
     *     location: string,
     *     facilityType: string,
     *     description: string,
     *     floorArea: string,
     *     memberCapacity: string,
     *     equipment: list<array{label: string, value: string, note: string}>,
     *     equipmentSummary: string
     * }
     */
    private function buildGymListing(array $submission): array
    {
        $equipment = [];
        foreach ([
            'bench_count' => 'Benches',
            'monolift_count' => 'Monolifts',
            'deadlift_platform_count' => 'Deadlift platforms',
            'texas_power_bar_count' => 'Texas power bars',
            'eleiko_bar_count' => 'Eleiko bars',
            'deadlift_specialty_bar_count' => 'Specialty deadlift bars',
            'kabuki_bar_count' => 'Kabuki bars',
            'reverse_hyper_count' => 'Reverse hypers',
            'belt_squat_count' => 'Belt squats',
            'ghd_count' => 'GHDs',
        ] as $field => $label) {
            if ($submission[$field] > 0) {
                $equipment[] = [
                    'label' => $label,
                    'value' => number_format($submission[$field]) . ' units',
                    'note' => '',
                ];
            }
        }

        if ($submission['calibrated_weight_kg'] > 0 || $submission['calibrated_brands'] !== []) {
            $equipment[] = [
                'label' => 'Calibrated plates',
                'value' => $submission['calibrated_weight_kg'] > 0
                    ? number_format($submission['calibrated_weight_kg']) . ' kg'
                    : implode(', ', $submission['calibrated_brands']),
                'note' => $submission['calibrated_weight_kg'] > 0
                    ? implode(', ', $submission['calibrated_brands'])
                    : '',
            ];
        }

        if ($submission['dumbbell_peak_kg'] > 0) {
            $equipment[] = [
                'label' => 'Dumbbells',
                'value' => 'Up to ' . number_format($submission['dumbbell_peak_kg']) . ' kg',
                'note' => '',
            ];
        }

        foreach ($submission['machines'] as $machine) {
            $details = [];
            if ($machine['count'] !== null) {
                $details[] = number_format($machine['count']) . ' units';
            }
            if ($machine['max_weight_kg'] !== null) {
                $details[] = number_format($machine['max_weight_kg']) . ' kg';
            }
            $equipment[] = [
                'label' => trim($machine['name']) !== '' ? $machine['name'] : self::LOREM_IPSUM,
                'value' => $details !== [] ? implode(' · ', $details) : self::LOREM_IPSUM,
                'note' => '',
            ];
        }

        if ($equipment === []) {
            $equipment[] = [
                'label' => 'Equipment',
                'value' => self::LOREM_IPSUM,
                'note' => self::LOREM_IPSUM,
            ];
        }

        $location = implode(' · ', array_filter([
            trim($submission['address']),
            trim(implode(' ', array_filter([
                trim($submission['city']),
                trim($submission['postal_code']),
            ]))),
        ]));

        return [
            'name' => trim($submission['name']) !== '' ? $submission['name'] : self::LOREM_IPSUM,
            'location' => $location !== '' ? $location : self::LOREM_IPSUM,
            'facilityType' => trim($submission['facility_type']) !== ''
                ? ucfirst(str_replace('-', ' ', $submission['facility_type']))
                : self::LOREM_IPSUM,
            'description' => self::LOREM_IPSUM,
            'floorArea' => $submission['floor_area_sqm'] > 0
                ? number_format($submission['floor_area_sqm']) . ' m²'
                : self::LOREM_IPSUM,
            'memberCapacity' => $submission['member_capacity'] > 0
                ? number_format($submission['member_capacity']) . ' members'
                : self::LOREM_IPSUM,
            'equipment' => $equipment,
            'equipmentSummary' => implode('; ', array_map(
                static fn (array $item): string => $item['label'] . ': ' . $item['value'],
                $equipment,
            )),
        ];
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'pageTitle' => 'Nie znaleziono strony',
            'pageLanguage' => 'pl',
        ]);
    }
}