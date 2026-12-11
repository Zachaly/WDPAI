<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Repository\GymSubmissionRepository;

final class LeaderboardController extends AppController
{
    private const LOREM_IPSUM = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.';

    public function index(): void
    {
        $this->render('leaderboard', [
            'pageTitle' => 'Global Leaderboards — IronPulse',
            'pageDescription' => 'Powerlifting totals, spotter karma, and recent community-submitted gym details.',
            'bodyClass' => 'leaderboard-page',
            'pageStylesheets' => ['/css/page-components.css', '/css/leaderboard.css'],
            'sanctuaries' => $this->sanctuaryListings(),
        ]);
    }

    /**
     * @return list<array{rank: string, name: string, details: string, facilityType: string, equipment: string}>
     */
    private function sanctuaryListings(): array
    {
        $submissions = (new GymSubmissionRepository(Database::connect()))->findSubmitted(5);
        if ($submissions === []) {
            return [[
                'rank' => '1',
                'name' => self::LOREM_IPSUM,
                'details' => self::LOREM_IPSUM,
                'facilityType' => self::LOREM_IPSUM,
                'equipment' => self::LOREM_IPSUM,
            ]];
        }

        $listings = [];
        foreach ($submissions as $index => $submission) {
            $equipment = [];
            foreach ([
                'bench_count' => 'benches',
                'monolift_count' => 'monolifts',
                'deadlift_platform_count' => 'deadlift platforms',
                'texas_power_bar_count' => 'Texas power bars',
                'eleiko_bar_count' => 'Eleiko bars',
                'deadlift_specialty_bar_count' => 'specialty deadlift bars',
                'kabuki_bar_count' => 'Kabuki bars',
                'reverse_hyper_count' => 'reverse hypers',
                'belt_squat_count' => 'belt squats',
                'ghd_count' => 'GHDs',
            ] as $field => $label) {
                if ($submission[$field] > 0) {
                    $equipment[] = number_format($submission[$field]) . ' ' . $label;
                }
            }
            if ($submission['calibrated_weight_kg'] > 0 || $submission['calibrated_brands'] !== []) {
                $calibratedPlates = $submission['calibrated_weight_kg'] > 0
                    ? number_format($submission['calibrated_weight_kg']) . ' kg calibrated plates'
                    : 'Calibrated plates';
                if ($submission['calibrated_brands'] !== []) {
                    $calibratedPlates .= ' (' . implode(', ', $submission['calibrated_brands']) . ')';
                }
                $equipment[] = $calibratedPlates;
            }
            if ($submission['dumbbell_peak_kg'] > 0) {
                $equipment[] = 'dumbbells up to ' . number_format($submission['dumbbell_peak_kg']) . ' kg';
            }
            foreach ($submission['machines'] as $machine) {
                $machineDetails = [];
                if ($machine['count'] !== null) {
                    $machineDetails[] = number_format($machine['count']) . ' units';
                }
                if ($machine['max_weight_kg'] !== null) {
                    $machineDetails[] = number_format($machine['max_weight_kg']) . ' kg';
                }
                $equipment[] = implode(' ', array_filter([
                    trim($machine['name']) !== '' ? $machine['name'] : self::LOREM_IPSUM,
                    $machineDetails !== [] ? '(' . implode(', ', $machineDetails) . ')' : '',
                ]));
            }

            $cityAndPostalCode = trim(implode(' ', array_filter([
                trim($submission['city']),
                trim($submission['postal_code']),
            ])));
            $location = implode(' · ', array_filter([
                trim($submission['address']),
                $cityAndPostalCode,
            ]));

            $listings[] = [
                'rank' => (string) ($index + 1),
                'name' => trim($submission['name']) !== '' ? $submission['name'] : self::LOREM_IPSUM,
                'details' => $location !== '' ? $location : self::LOREM_IPSUM,
                'facilityType' => trim($submission['facility_type']) !== ''
                    ? ucfirst(str_replace('-', ' ', $submission['facility_type']))
                    : self::LOREM_IPSUM,
                'equipment' => $equipment !== [] ? implode(', ', $equipment) : self::LOREM_IPSUM,
            ];
        }

        return $listings;
    }
}
