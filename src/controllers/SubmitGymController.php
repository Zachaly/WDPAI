<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\GymSubmission;
use App\Repository\GymSubmissionRepository;

final class SubmitGymController extends AppController
{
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
     * @param array<string, string|list<string>> $values
     * @return list<string>
     */
    private function validateDraft(array $values): array
    {
        $errors = [];
        $name = $this->stringValue($values, 'name');

        if ($name === '' || !$this->isWithinCharacterLimit($name, 150)) {
            $errors[] = 'Enter a sanctuary name of up to 150 characters.';
        }

        return $errors;
    }

    /**
     * @param array<string, string|list<string>> $values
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

        $this->validateInteger($values, 'floor_area_sqm', 'Floor footprint', 1, 1000000, $errors);
        $this->validateInteger($values, 'member_capacity', 'Active member cap', 1, 1000000, $errors);
        $this->validateInteger($values, 'bench_count', 'Competition bench count', 0, 1000000, $errors);
        $this->validateInteger($values, 'monolift_count', 'Monolift and rig count', 0, 1000000, $errors);
        $this->validateInteger($values, 'deadlift_platform_count', 'Deadlift platform count', 0, 1000000, $errors);
        $this->validateInteger($values, 'texas_power_bar_count', 'Texas Power Bar count', 0, 1000000, $errors);
        $this->validateInteger($values, 'eleiko_bar_count', 'Eleiko bar count', 0, 1000000, $errors);
        $this->validateInteger($values, 'deadlift_specialty_bar_count', 'Deadlift specialty bar count', 0, 1000000, $errors);
        $this->validateInteger($values, 'kabuki_bar_count', 'Kabuki specialty bar count', 0, 1000000, $errors);
        $this->validateInteger($values, 'reverse_hyper_count', 'Reverse hyper count', 0, 1000000, $errors);
        $this->validateInteger($values, 'belt_squat_count', 'Belt squat count', 0, 1000000, $errors);
        $this->validateInteger($values, 'ghd_count', 'GHD unit count', 0, 1000000, $errors);
        $this->validateInteger($values, 'dumbbell_peak_kg', 'Dumbbell peak', 0, 1000000, $errors);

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
     * @param array<string, string|list<string>> $values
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
     * @param array<string, string|list<string>> $values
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
     * @return array<string, string|list<string>>
     */
    private function formValuesFromPost(): array
    {
        return [
            'name' => trim($this->postString('name')),
            'address' => trim($this->postString('address')),
            'city' => trim($this->postString('city')),
            'postal_code' => trim($this->postString('postal_code')),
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
     * @param array<string, string|list<string>> $values
     */
    private function stringValue(array $values, string $key): string
    {
        $value = $values[$key] ?? '';

        return is_string($value) ? $value : '';
    }

    /**
     * @param array<string, string|list<string>> $values
     * @return list<string>
     */
    private function listValue(array $values, string $key): array
    {
        $value = $values[$key] ?? [];

        return is_array($value) ? array_values(array_filter($value, 'is_string')) : [];
    }

    /**
     * @param array<string, string|list<string>> $values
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
     * @param list<string> $errors
     * @param array<string, string|list<string>> $formValues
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
            'errors' => $errors,
            'formValues' => $formValues,
            'submitterHandle' => $submitterHandle ?? $this->sessionHandle(),
        ];

        if ($successMessage !== null) {
            $variables['successMessage'] = $successMessage;
        }

        $this->render('submit-gym', $variables);
    }
}
