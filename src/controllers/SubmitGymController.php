<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\GymSubmission;
use App\Repository\GymSubmissionRepository;

final class SubmitGymController extends AppController
{
    private const LOREM_IPSUM = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.';

    private const FACILITY_TYPES = [
        'underground',
        'meet-venue',
        'hardcore-club',
        'olympic-bunker',
    ];

    private const SUBMITTER_ROLES = [
        'athlete-member',
        'owner-staff',
        'independent-auditor',
    ];

    private const CALIBRATED_BRANDS = [
        'eleiko',
        'ivanko',
        'rogue-kg',
        'hansu',
    ];

    private const SCALE_TOLERANCES = [
        '10g',
        '25g',
        'uncertified',
    ];

    private const CHALK_PROTOCOLS = [
        'raw-chalk-barrels',
        'byo-chalk',
        'liquid-only',
    ];

    private const DEADLIFT_POLICIES = [
        'drops-permitted',
        'ammonia-permitted',
        'barefoot-encouraged',
    ];

    public function index(): void
    {
        $status = $_GET['status'] ?? '';
        $successMessage = match (is_string($status) ? $status : '') {
            'draft' => 'Draft saved to your account.',
            default => null,
        };

        $this->renderPage(successMessage: $successMessage);
    }

    public function store(): void
    {
        $userId = $this->sessionUserId();
        if ($userId === null) {
            $this->redirect('/login');
        }

        $values = $this->formValuesFromPost();

        if (!$this->isCsrfTokenValid($this->postString('csrfToken'))) {
            http_response_code(403);
            $this->renderPage(
                errors: ['The form has expired. Refresh the page and try again.'],
                formValues: $values,
            );
            return;
        }

        $intent = $this->postString('intent');
        if (!in_array($intent, ['draft', 'publish'], true)) {
            http_response_code(422);
            $this->renderPage(
                errors: ['Choose whether to save a draft or submit the sanctuary for review.'],
                formValues: $values,
            );
            return;
        }

        $errors = $intent === 'publish'
            ? $this->validateSubmission($values)
            : $this->validateDraft($values);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderPage(
                errors: $errors,
                formValues: $values,
            );
            return;
        }

        $status = $intent === 'draft' ? 'draft' : 'pending';
        $submission = $this->buildSubmission($userId, $status, $values);
        $repository = new GymSubmissionRepository(Database::connect());

        if (
            $repository->exists(
                name: $submission->name,
                address: $submission->address,
                city: $submission->city,
                postalCode: $submission->postalCode,
            )
        ) {
            http_response_code(422);
            $this->renderPage(
                errors: ['A sanctuary with the same name, address, city, and postal code already exists.'],
                formValues: $values,
            );
            return;
        }

        $repository->create($submission);

        $this->redirect('/submit-gym?status=' . ($status === 'draft' ? 'draft' : 'submitted'));
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     * @return list<string>
     */
    private function validateDraft(array $values): array
    {
        $errors = [];
        $name = $this->stringValue($values, 'name');

        if ($name === '' || !$this->isWithinCharacterLimit($name, 150)) {
            $errors[] = 'Enter a sanctuary name of up to 150 characters.';
        }

        $this->validateMachineRows($values, $errors, requireComplete: false);

        return $errors;
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     * @return list<string>
     */
    private function validateSubmission(array $values): array
    {
        $errors = $this->validateDraft($values);

        if (
            $this->stringValue($values, 'address') === ''
            || !$this->isWithinCharacterLimit($this->stringValue($values, 'address'), 255)
        ) {
            $errors[] = 'Enter a street address of up to 255 characters.';
        }

        if (
            $this->stringValue($values, 'city') === ''
            || !$this->isWithinCharacterLimit($this->stringValue($values, 'city'), 100)
        ) {
            $errors[] = 'Enter a city and state of up to 100 characters.';
        }

        if (
            $this->stringValue($values, 'postal_code') === ''
            || !$this->isWithinCharacterLimit($this->stringValue($values, 'postal_code'), 20)
        ) {
            $errors[] = 'Enter a postal code of up to 20 characters.';
        }

        if (!in_array($this->stringValue($values, 'facility_type'), self::FACILITY_TYPES, true)) {
            $errors[] = 'Select a sanctuary classification.';
        }

        if (!in_array($this->stringValue($values, 'submitter_role'), self::SUBMITTER_ROLES, true)) {
            $errors[] = 'Select your submitter role.';
        }

        $this->validateMachineRows($values, $errors, requireComplete: true);

        $this->validateInteger($values, 'floor_area_sqm', 'Floor footprint', 1, 1000000, $errors);
        $this->validateInteger($values, 'member_capacity', 'Active member cap', 1, 1000000, $errors);

        if ($this->listValue($values, 'calibrated_brands') === []) {
            $errors[] = 'Select at least one verified calibrated plate brand.';
        }

        if (!in_array($this->stringValue($values, 'scale_tolerance'), self::SCALE_TOLERANCES, true)) {
            $errors[] = 'Select a scale weight tolerance certification.';
        }

        $this->validateInteger($values, 'calibrated_weight_kg', 'Total calibrated weight', 1500, 10000000, $errors);

        return array_values(array_unique($errors));
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     * @param list<string> $errors
     */
    private function validateInteger(
        array $values,
        string $key,
        string $label,
        int $minimum,
        int $maximum,
        array &$errors,
    ): void {
        $raw = $this->stringValue($values, $key);
        if (preg_match('/\A\d+\z/', $raw) !== 1) {
            $errors[] = $label . ' must be a whole number.';
            return;
        }

        $value = (int) $raw;
        if ($value < $minimum || $value > $maximum) {
            $errors[] = sprintf('%s must be between %d and %d.', $label, $minimum, $maximum);
        }
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     * @param list<string> $errors
     */
    private function validateMachineRows(array $values, array &$errors, bool $requireComplete): void
    {
        $rows = $this->machineFormRows($values);
        $hasMachine = false;

        foreach ($rows as $index => $row) {
            $name = trim($row['name']);
            $count = trim($row['count']);
            $maxWeight = trim($row['max_weight_kg']);
            if ($name === '' && $count === '' && $maxWeight === '') {
                continue;
            }

            $hasMachine = true;
            $rowNumber = $index + 1;

            if ($name === '') {
                if ($requireComplete) {
                    $errors[] = sprintf('Machine %d needs a name.', $rowNumber);
                }
            } elseif (!$this->isWithinCharacterLimit($name, 100)) {
                $errors[] = sprintf('Machine %d name must be 100 characters or fewer.', $rowNumber);
            }

            if ($count === '') {
                if ($requireComplete) {
                    $errors[] = sprintf('Enter a count for machine %d.', $rowNumber);
                }
            } elseif (preg_match('/\A\d{1,7}\z/', $count) !== 1 || (int) $count < 1 || (int) $count > 1000000) {
                $errors[] = sprintf('Machine %d count must be between 1 and 1,000,000.', $rowNumber);
            }

            if ($maxWeight === '') {
                if ($requireComplete) {
                    $errors[] = sprintf('Enter the maximum weight for machine %d.', $rowNumber);
                }
            } elseif (
                preg_match('/\A\d{1,7}(?:\.\d{1,2})?\z/', $maxWeight) !== 1
                || (float) $maxWeight > 1000000
            ) {
                $errors[] = sprintf('Machine %d max weight must be between 0 and 1,000,000 KG.', $rowNumber);
            }
        }

        if ($requireComplete && !$hasMachine) {
            $errors[] = 'Add at least one machine.';
        }
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     */
    private function buildSubmission(int $userId, string $status, array $values): GymSubmission
    {
        $facilityType = $this->stringValue($values, 'facility_type');
        $submitterRole = $this->stringValue($values, 'submitter_role');
        $scaleTolerance = $this->stringValue($values, 'scale_tolerance');

        return new GymSubmission(
            id: null,
            userId: $userId,
            status: $status,
            name: $this->stringValue($values, 'name'),
            address: $this->stringValue($values, 'address'),
            city: $this->stringValue($values, 'city'),
            postalCode: $this->stringValue($values, 'postal_code'),
            machines: $this->machineRowsForSubmission($values),
            facilityType: in_array($facilityType, self::FACILITY_TYPES, true)
                ? $facilityType
                : self::FACILITY_TYPES[0],
            floorAreaSqm: $this->integerValue($values, 'floor_area_sqm'),
            memberCapacity: $this->integerValue($values, 'member_capacity'),
            submitterRole: in_array($submitterRole, self::SUBMITTER_ROLES, true)
                ? $submitterRole
                : self::SUBMITTER_ROLES[0],
            benchCount: $this->integerValue($values, 'bench_count'),
            monoliftCount: $this->integerValue($values, 'monolift_count'),
            deadliftPlatformCount: $this->integerValue($values, 'deadlift_platform_count'),
            texasPowerBarCount: $this->integerValue($values, 'texas_power_bar_count'),
            eleikoBarCount: $this->integerValue($values, 'eleiko_bar_count'),
            deadliftSpecialtyBarCount: $this->integerValue($values, 'deadlift_specialty_bar_count'),
            kabukiBarCount: $this->integerValue($values, 'kabuki_bar_count'),
            calibratedBrands: $this->listValue($values, 'calibrated_brands'),
            calibratedWeightKg: $this->integerValue($values, 'calibrated_weight_kg'),
            scaleTolerance: in_array($scaleTolerance, self::SCALE_TOLERANCES, true)
                ? $scaleTolerance
                : self::SCALE_TOLERANCES[0],
            reverseHyperCount: $this->integerValue($values, 'reverse_hyper_count'),
            beltSquatCount: $this->integerValue($values, 'belt_squat_count'),
            ghdCount: $this->integerValue($values, 'ghd_count'),
            dumbbellPeakKg: $this->integerValue($values, 'dumbbell_peak_kg'),
            chalkProtocol: $this->listValue($values, 'chalk_protocol'),
            deadliftPolicy: $this->listValue($values, 'deadlift_policy'),
        );
    }

    /**
     * @return array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>>
     */
    private function formValuesFromPost(): array
    {
        return [
            'name' => trim($this->postString('name')),
            'address' => trim($this->postString('address')),
            'city' => trim($this->postString('city')),
            'postal_code' => trim($this->postString('postal_code')),
            'machines' => $this->postMachineRows(),
            'facility_type' => $this->postString('facility_type'),
            'floor_area_sqm' => trim($this->postString('floor_area_sqm')),
            'member_capacity' => trim($this->postString('member_capacity')),
            'submitter_role' => $this->postString('submitter_role'),
            'bench_count' => trim($this->postString('bench_count')),
            'monolift_count' => trim($this->postString('monolift_count')),
            'deadlift_platform_count' => trim($this->postString('deadlift_platform_count')),
            'texas_power_bar_count' => trim($this->postString('texas_power_bar_count')),
            'eleiko_bar_count' => trim($this->postString('eleiko_bar_count')),
            'deadlift_specialty_bar_count' => trim($this->postString('deadlift_specialty_bar_count')),
            'kabuki_bar_count' => trim($this->postString('kabuki_bar_count')),
            'calibrated_brands' => $this->postList('calibrated_brands', self::CALIBRATED_BRANDS),
            'calibrated_weight_kg' => trim($this->postString('calibrated_weight_kg')),
            'scale_tolerance' => $this->postString('scale_tolerance'),
            'reverse_hyper_count' => trim($this->postString('reverse_hyper_count')),
            'belt_squat_count' => trim($this->postString('belt_squat_count')),
            'ghd_count' => trim($this->postString('ghd_count')),
            'dumbbell_peak_kg' => trim($this->postString('dumbbell_peak_kg')),
            'chalk_protocol' => $this->postList('chalk_protocol', self::CHALK_PROTOCOLS),
            'deadlift_policy' => $this->postList('deadlift_policy', self::DEADLIFT_POLICIES),
        ];
    }

    /**
     * @return list<array{name: string, count: string, max_weight_kg: string}>
     */
    private function postMachineRows(): array
    {
        $posted = $_POST['machines'] ?? [];
        if (!is_array($posted)) {
            return [];
        }

        $rows = [];
        foreach ($posted as $row) {
            if (!is_array($row)) {
                continue;
            }

            $rows[] = [
                'name' => is_string($row['name'] ?? null) ? trim($row['name']) : '',
                'count' => is_string($row['count'] ?? null) ? trim($row['count']) : '',
                'max_weight_kg' => is_string($row['max_weight_kg'] ?? null)
                    ? trim($row['max_weight_kg'])
                    : '',
            ];
        }

        return $rows;
    }

    /**
     * @param list<string> $allowed
     * @return list<string>
     */
    private function postList(string $name, array $allowed): array
    {
        $posted = $_POST[$name] ?? [];
        if (!is_array($posted)) {
            return [];
        }

        $values = [];
        foreach ($posted as $value) {
            if (is_string($value) && in_array($value, $allowed, true) && !in_array($value, $values, true)) {
                $values[] = $value;
            }
        }

        return $values;
    }

    private function postString(string $name): string
    {
        $value = $_POST[$name] ?? '';

        return is_string($value) ? $value : '';
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     */
    private function stringValue(array $values, string $key): string
    {
        $value = $values[$key] ?? '';

        return is_string($value) ? $value : '';
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     * @return list<string>
     */
    private function listValue(array $values, string $key): array
    {
        $value = $values[$key] ?? [];

        return is_array($value) ? array_values(array_filter($value, 'is_string')) : [];
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     * @return list<array{name: string, count: ?int, max_weight_kg: ?float}>
     */
    private function machineRowsForSubmission(array $values): array
    {
        $machines = [];
        foreach ($this->machineFormRows($values) as $row) {
            $name = trim($row['name']);
            $count = trim($row['count']);
            $maxWeight = trim($row['max_weight_kg']);
            if ($name === '' && $count === '' && $maxWeight === '') {
                continue;
            }

            $machines[] = [
                'name' => $name,
                'count' => preg_match('/\A\d{1,7}\z/', $count) === 1 ? (int) $count : null,
                'max_weight_kg' => preg_match('/\A\d{1,7}(?:\.\d{1,2})?\z/', $maxWeight) === 1
                    ? (float) $maxWeight
                    : null,
            ];
        }

        return $machines;
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     * @return list<array{name: string, count: string, max_weight_kg: string}>
     */
    private function machineFormRows(array $values): array
    {
        $rows = $values['machines'] ?? [];
        if (!is_array($rows)) {
            return [];
        }

        $validRows = [];
        foreach ($rows as $row) {
            if (is_array($row)) {
                $validRows[] = [
                    'name' => is_string($row['name'] ?? null) ? $row['name'] : '',
                    'count' => is_string($row['count'] ?? null) ? $row['count'] : '',
                    'max_weight_kg' => is_string($row['max_weight_kg'] ?? null)
                        ? $row['max_weight_kg']
                        : '',
                ];
            }
        }

        return $validRows;
    }

    /**
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $values
     */
    private function integerValue(array $values, string $key): int
    {
        $raw = $this->stringValue($values, $key);

        return preg_match('/\A\d+\z/', $raw) === 1 ? (int) $raw : 0;
    }

    private function isWithinCharacterLimit(string $value, int $limit): bool
    {
        $length = preg_match_all('/./us', $value);

        return $length !== false && $length <= $limit;
    }

    private function sessionUserId(): ?int
    {
        $userId = $_SESSION['user_id'] ?? null;

        if (is_int($userId)) {
            return $userId;
        }

        if (is_string($userId) && ctype_digit($userId)) {
            return (int) $userId;
        }

        return null;
    }

    private function sessionHandle(): string
    {
        $handle = $_SESSION['user_handle'] ?? '';

        return is_string($handle) ? $handle : '';
    }

    /**
     * @return list<array{name: string, location: string, facilityType: string, equipment: string}>
     */
    private function recentGymSubmissions(): array
    {
        $submissions = (new GymSubmissionRepository(Database::connect()))->findSubmitted(3);
        if ($submissions === []) {
            return [[
                'name' => self::LOREM_IPSUM,
                'location' => self::LOREM_IPSUM,
                'facilityType' => self::LOREM_IPSUM,
                'equipment' => self::LOREM_IPSUM,
            ]];
        }

        $listings = [];
        foreach ($submissions as $submission) {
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
                'name' => trim($submission['name']) !== '' ? $submission['name'] : self::LOREM_IPSUM,
                'location' => $location !== '' ? $location : self::LOREM_IPSUM,
                'facilityType' => trim($submission['facility_type']) !== ''
                    ? ucfirst(str_replace('-', ' ', $submission['facility_type']))
                    : self::LOREM_IPSUM,
                'equipment' => $equipment !== [] ? implode(', ', $equipment) : self::LOREM_IPSUM,
            ];
        }

        return $listings;
    }

    /**
     * @param list<string> $errors
     * @param array<string, string|list<string>|list<array{name: string, count: string, max_weight_kg: string}>> $formValues
     */
    private function renderPage(
        ?string $successMessage = null,
        array $errors = [],
        array $formValues = [],
        ?string $submitterHandle = null,
    ): void {
        $variables = [
            'pageTitle' => 'Submit a Sanctuary — IronPulse',
            'pageDescription' => 'Submit an independent strength sanctuary for a peer-verified IronPulse hardware audit.',
            'bodyClass' => 'submit-gym-page',
            'pageStylesheets' => ['/css/page-components.css', '/css/submit-gym.css'],
            'pageScripts' => ['/js/submit-gym.js'],
            'errors' => $errors,
            'formValues' => $formValues,
            'submitterHandle' => $submitterHandle ?? $this->sessionHandle(),
            'recentGymSubmissions' => $this->recentGymSubmissions(),
        ];

        if ($successMessage !== null) {
            $variables['successMessage'] = $successMessage;
        }

        $this->render('submit-gym', $variables);
    }
}
