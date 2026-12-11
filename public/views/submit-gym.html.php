<?php

declare(strict_types=1);

$iconPrefix = 'sg';
$desktopHeaderComponent = [
    'class' => 'site-header sg-desktop-header',
    'navigationClass' => 'main-nav',
    'activePage' => 'submit-gym',
    'singleLineNavigation' => true,
    'searchHref' => '#facility-identity',
    'searchLabel' => 'Go to facility identity',
];
$mobileHeaderComponent = [
    'headerClass' => 'sg-mobile-header page-mobile-header',
    'brandClass' => 'sg-mobile-brand page-mobile-brand',
    'liveClass' => 'sg-live page-live-badge',
];
$mobileNavComponent = [
    'class' => 'sg-mobile-nav page-mobile-nav',
    'activePage' => 'submit-gym',
    'items' => [
        ['href' => '/leaderboard', 'page' => 'leaderboard', 'icon' => 'trophy', 'label' => 'BOARD'],
        ['href' => '/forum', 'page' => 'forum', 'icon' => 'forum', 'label' => 'FORUM'],
        ['href' => '/gear', 'page' => 'gear', 'icon' => 'dumbbell', 'label' => 'GEAR'],
        ['href' => '/submit-gym', 'page' => 'submit-gym', 'icon' => 'pin', 'label' => 'SUBMIT'],
    ],
];
$footerComponent = [
    'class' => 'sg-footer page-footer',
    'gridClass' => 'sg-container sg-footer-grid page-footer-grid',
    'brandClass' => 'sg-footer-brand page-footer-brand',
    'logoClass' => 'sg-footer-logo',
    'logoMarkClass' => '',
    'logoTextClass' => '',
    'description' => 'High-performance telemetry and facility intelligence for strength sports. Real-time rack occupancy, calibrated plate tracking, and authentic powerlifting and weightlifting community culture.',
    'networkTag' => 'small',
    'boldNetworkSeparator' => false,
    'headingTag' => 'b',
    'showSystemDot' => false,
    'bottomClass' => 'sg-container sg-footer-bottom page-footer-bottom',
    'columns' => [
        ['heading' => 'DISCOVERY', 'links' => [
            ['href' => '/', 'label' => 'Gym Directory'],
            ['href' => '/gear', 'label' => 'Calibrated Gear'],
            ['href' => '/leaderboard', 'label' => 'Facility Rankings'],
            ['href' => '/submit-gym', 'label' => 'Submit Strength Hub'],
        ]],
        ['heading' => 'COMMUNITY HUB', 'links' => [
            ['href' => '/forum', 'label' => 'Discussion Boards'],
            ['href' => '/forum#discussion-meet-debrief', 'label' => 'Meet Preparation'],
            ['href' => '/forum#discussion-gear-review', 'label' => 'Barbell Calibration Logs'],
            ['href' => '/leaderboard#spotter-karma', 'label' => 'Coach Directory'],
        ]],
        ['heading' => 'TELEMETRY & LEGAL', 'links' => [
            ['href' => '/submit-gym', 'label' => 'Terms of Service'],
            ['href' => '/submit-gym', 'label' => 'Privacy Policy'],
            ['href' => '/gear#hardware-index', 'label' => 'Hardware Specs & API'],
            ['href' => '/leaderboard', 'label' => 'Live System Status'],
        ]],
    ],
];

$formValues = is_array($formValues ?? null) ? $formValues : [];
$errors = is_array($errors ?? null) ? array_values(array_filter($errors, 'is_string')) : [];
$successMessage = is_string($successMessage ?? null) ? $successMessage : '';
$e = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$fieldDefault = static function (string $key, string $default = '') use ($formValues): string {
    $value = $formValues[$key] ?? $default;

    return is_scalar($value) ? (string) $value : $default;
};
$fieldSelected = static function (string $key, string $value, string $default = '') use ($formValues): string {
    $current = $formValues[$key] ?? $default;

    return is_scalar($current) && (string) $current === $value ? ' selected' : '';
};
$fieldChecked = static function (string $key, string $value, string $default = '') use ($formValues): string {
    $current = $formValues[$key] ?? $default;

    return is_scalar($current) && (string) $current === $value ? ' checked' : '';
};
$listValue = static function (string $key, array $default = []) use ($formValues): array {
    $value = $formValues[$key] ?? $default;

    return is_array($value) ? array_values(array_filter($value, 'is_string')) : $default;
};
$listChecked = static fn (array $values, string $value): string => in_array($value, $values, true) ? ' checked' : '';
$calibratedBrands = $listValue('calibrated_brands', ['eleiko', 'ivanko']);
$chalkProtocol = $listValue('chalk_protocol', ['raw-chalk-barrels', 'byo-chalk']);
$deadliftPolicy = $listValue('deadlift_policy', ['drops-permitted', 'ammonia-permitted']);
$machineRows = $formValues['machines'] ?? [];
$machineRows = is_array($machineRows)
    ? array_values(array_filter($machineRows, 'is_array'))
    : [];
if ($machineRows === []) {
    $machineRows = [['name' => '', 'count' => '', 'max_weight_kg' => '']];
}
$machineRowValue = static function (array $row, string $key): string {
    $value = $row[$key] ?? '';

    return is_scalar($value) ? (string) $value : '';
};
?>
<svg class="icon-sprite" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <symbol id="sg-dumbbell" viewBox="0 0 24 24"><path d="M3 9v6M6.5 7v10M17.5 7v10M21 9v6M6.5 12h11"/></symbol>
    <symbol id="sg-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></symbol>
    <symbol id="sg-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v5.5c0 5-3.4 8.2-8 9.5-4.6-1.3-8-4.5-8-9.5V6l8-3Z"/><path d="m8.5 12 2.4 2.4 4.6-5"/></symbol>
    <symbol id="sg-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="sg-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="sg-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.2 2.4 2.4 4.6-5"/></symbol>
    <symbol id="sg-bars" viewBox="0 0 24 24"><path d="M3 9v6M6.5 7v10M17.5 7v10M21 9v6M6.5 12h11"/></symbol>
    <symbol id="sg-rack" viewBox="0 0 24 24"><path d="M5 3v18M19 3v18M5 7h14M5 16h14M8 7v9m8-9v9"/></symbol>
    <symbol id="sg-weight" viewBox="0 0 24 24"><path d="M3 9v6m3-9v12m12-12v12m3-9v6M6 12h12"/></symbol>
    <symbol id="sg-scale" viewBox="0 0 24 24"><path d="M12 3v18m-8-4h16M6 17l-3 4m15-4 3 4M5 9c0-2 3-4 7-4s7 2 7 4M4 9l-2 5h5L4 9Zm16 0-3 5h5l-2-5Z"/></symbol>
    <symbol id="sg-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="sg-trophy" viewBox="0 0 24 24"><path d="M8 4h8v5a4 4 0 0 1-8 0V4ZM8 5H4v2a4 4 0 0 0 4 4m8-6h4v2a4 4 0 0 1-4 4m-4 2v5m-4 3h8m-7-3h6"/></symbol>
    <symbol id="sg-key" viewBox="0 0 24 24"><circle cx="8" cy="15" r="5"/><path d="m11.5 11.5 8-8 2 2-2 2 2 2-3 3-2-2-2 2"/></symbol>
    <symbol id="sg-warning" viewBox="0 0 24 24"><path d="m12 3 10 18H2L12 3Z"/><path d="M12 9v5m0 3h.01"/></symbol>
    <symbol id="sg-forum" viewBox="0 0 24 24"><path d="M21 11.5a7.5 7.5 0 0 1-7.5 7.5H8l-5 3 1.3-4.6A8.5 8.5 0 1 1 21 11.5Z"/></symbol>
</svg>

<?php
require __DIR__ . '/components/desktop-header.html.php';
require __DIR__ . '/components/mobile-header.html.php';
?>

<main class="sg-main">
    <div class="sg-container">
        <div class="sg-system-bar">
            <div><span class="sg-system-id"><i></i>SYS-SUBMIT V3.1</span><span>VERIFICATION PROTOCOL // HARDWARE INTAKE</span><span class="sg-independent"><i></i>100% INDEPENDENT AUDIT</span></div>
            <div><span><svg class="icon"><use href="#sg-clock"></use></svg>AVG DISPATCH LATENCY: 18 HOURS</span><span class="sg-karma"><svg class="icon"><use href="#sg-trophy"></use></svg>KARMA BOUNTY: +250 PTS</span></div>
        </div>

        <section class="sg-hero">
            <div>
                <span class="sg-kicker"><svg class="icon"><use href="#sg-pin"></use></svg>SANCTUARY INTAKE / PEER AUDIT PROTOCOL</span>
                <h1>Submit a sanctuary:<br>hardware audit</h1>
                <p>Register an underground powerlifting warehouse, weightlifting bunker, or hardcore strength facility into the IronPulse hardware-verified manifest. Real-time rack counts, calibrated steel logs, zero commercial fluff.</p>
            </div>
            <aside class="sg-dispatch-card">
                <svg class="icon"><use href="#sg-shield"></use></svg>
                <div><strong>HARDWARE DISPATCH POOL</strong><b>Peer Verification System</b><span>Calibrated tolerance checked within 48h</span></div>
                <i></i>
            </aside>
        </section>

        <section class="sg-metrics" aria-label="Audit program statistics">
            <article><span>INDEXED SANCTUARIES</span><strong><?= $e(number_format($gymCount)) ?></strong><small><b>98.4%</b> Hardware Verified</small><svg class="icon"><use href="#sg-pin"></use></svg></article>
            <article><span>SUBMITTER REWARD</span><strong>+250</strong><small>Karma on Manifest Approval</small><svg class="icon"><use href="#sg-trophy"></use></svg></article>
            <article><span>COMMERCIAL FILTER</span><strong>ZERO FLUFF</strong><small>Commercial chains auto-rejected</small><svg class="icon"><use href="#sg-warning"></use></svg></article>
            <article><span>PEER DISPATCH SLA</span><strong>48H MAX</strong><small>Local lifter on-site validation</small><svg class="icon"><use href="#sg-clock"></use></svg></article>
        </section>

        <nav class="sg-steps" aria-label="Audit sections">
            <a class="is-active" href="#facility-identity"><span>01</span><span><b>ACTIVE PROTOCOL</b><small>Facility &amp; Location</small></span></a>
            <a href="#hardware-armory"><span>02</span><span><b>HARDWARE MANIFEST</b><small>Machines &amp; Plate Inventory</small></span></a>
            <a href="#culture-codes"><span>03</span><span><b>CULTURE CODES</b><small>Chalk, Deadlifts &amp; Access</small></span></a>
        </nav>

        <form id="submit-gym-form" class="sg-layout" action="/submit-gym" method="post" enctype="multipart/form-data">
            <div class="sg-form-column">
                <input type="hidden" name="csrfToken" value="<?= $e($csrfToken ?? '') ?>">

                <?php if ($errors !== []): ?>
                    <div class="sg-form-message sg-form-message-error" role="alert">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= $e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($successMessage !== ''): ?>
                    <p class="sg-form-message sg-form-message-success" role="status" aria-live="polite"><?= $e($successMessage) ?></p>
                <?php endif; ?>

                <?php if (empty($isAuthenticated)): ?>
                    <p class="sg-form-message sg-form-message-error">Sign in to submit a sanctuary. <a href="/login">Go to sign in</a>.</p>
                <?php endif; ?>

                <section class="sg-panel sg-section" id="facility-identity">
                    <div class="sg-section-heading">
                        <div class="sg-section-number"><svg class="icon"><use href="#sg-pin"></use></svg></div>
                        <div><span>SECTION 01 // IDENTITY AUDIT</span><h2>Facility Identity &amp; Metro Anchor</h2></div>
                        <b class="sg-required">MANDATORY</b>
                    </div>
                    <div class="sg-fields">
                        <label class="sg-field sg-field-wide">Sanctuary Legal / Underground Name<input type="text" name="name" maxlength="150" value="<?= $e($fieldDefault('name', 'Black Mountain Strength Compound')) ?>" autocomplete="organization" required></label>
                        <label class="sg-field sg-field-wide">Street Address<input type="text" name="address" maxlength="255" value="<?= $e($fieldDefault('address', '4820 E 7th St, Suite B')) ?>" autocomplete="street-address" required></label>
                        <label class="sg-field">City &amp; State<input type="text" name="city" maxlength="100" value="<?= $e($fieldDefault('city', 'Austin, TX')) ?>" autocomplete="address-level2" required></label>
                        <label class="sg-field">Postal Code / Metro Hub<input type="text" name="postal_code" maxlength="20" value="<?= $e($fieldDefault('postal_code', '78702')) ?>" autocomplete="postal-code" required></label>
                    </div>
                    <fieldset class="sg-classification">
                        <legend>Sanctuary Classification</legend>
                        <label><input type="radio" name="facility_type" value="underground"<?= $fieldChecked('facility_type', 'underground', 'underground') ?>><span><b>Underground Warehouse / 24/7 Keycard</b><small>Fob-based access, industrial zone, no commercial policies</small></span></label>
                        <label><input type="radio" name="facility_type" value="meet-venue"<?= $fieldChecked('facility_type', 'meet-venue') ?>><span><b>Sanctioned Meet Venue</b><small>USAPL / IPF / WRPF certified platforms and calibrated weigh-in station</small></span></label>
                        <label><input type="radio" name="facility_type" value="hardcore-club"<?= $fieldChecked('facility_type', 'hardcore-club') ?>><span><b>Hardcore Powerlifting &amp; Strongman Club</b><small>Atlas stones, yokes, logs, mono, metal plates</small></span></label>
                        <label><input type="radio" name="facility_type" value="olympic-bunker"<?= $fieldChecked('facility_type', 'olympic-bunker') ?>><span><b>Olympic Weightlifting Bunker</b><small>Full Wolfwood insert decks, Eleiko bearing bars, jerk blocks</small></span></label>
                    </fieldset>
                    <div class="sg-fields sg-fields-bottom">
                        <label class="sg-field">Floor Footprint<input type="number" name="floor_area_sqm" value="<?= $e($fieldDefault('floor_area_sqm', '700')) ?>" min="1" required><span class="sg-unit">SQ M</span></label>
                        <label class="sg-field">Active Member Cap<input type="number" name="member_capacity" value="<?= $e($fieldDefault('member_capacity', '180')) ?>" min="1" required><span class="sg-unit">LIFTERS</span></label>
                        <label class="sg-field">Your Submitter Role<select name="submitter_role"><option value="athlete-member"<?= $fieldSelected('submitter_role', 'athlete-member', 'athlete-member') ?>>Competitive Athlete / Member</option><option value="owner-staff"<?= $fieldSelected('submitter_role', 'owner-staff') ?>>Facility Owner / Staff</option><option value="independent-auditor"<?= $fieldSelected('submitter_role', 'independent-auditor') ?>>Independent Auditor</option></select></label>
                    </div>
                </section>

                <section class="sg-panel sg-section" id="hardware-armory">
                    <div class="sg-section-heading">
                        <div class="sg-section-number"><svg class="icon"><use href="#sg-bars"></use></svg></div>
                        <div><span>SECTION 02 // CORE TELEMETRY</span><h2>Hardware Manifest &amp; Machine Inventory</h2></div>
                        <b class="sg-weight-badge">AUDIT WEIGHT: 60%</b>
                    </div>
                    <div class="sg-machine-list" data-machine-list>
                        <div class="sg-machine-columns" aria-hidden="true">
                            <span>Machine name</span><span>Count</span><span>Max weight (KG)</span><span></span>
                        </div>
                        <div class="sg-machine-rows" data-machine-rows>
                            <?php foreach ($machineRows as $index => $machineRow): ?>
                                <div class="sg-machine-row" data-machine-row>
                                    <label><span class="sg-sr-only">Machine name</span><input data-machine-field="name" type="text" name="machines[<?= $e($index) ?>][name]" maxlength="100" placeholder="e.g. Squat rack" value="<?= $e($machineRowValue($machineRow, 'name')) ?>"></label>
                                    <label><span class="sg-sr-only">Count</span><input data-machine-field="count" type="number" name="machines[<?= $e($index) ?>][count]" min="1" max="1000000" step="1" placeholder="e.g. 4" value="<?= $e($machineRowValue($machineRow, 'count')) ?>"></label>
                                    <label><span class="sg-sr-only">Max weight in kilograms</span><input data-machine-field="max_weight_kg" type="number" name="machines[<?= $e($index) ?>][max_weight_kg]" min="0" max="1000000" step="0.01" placeholder="e.g. 500" value="<?= $e($machineRowValue($machineRow, 'max_weight_kg')) ?>"></label>
                                    <button class="sg-remove-machine" type="button" data-remove-machine aria-label="Remove machine row">&times;</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <template data-machine-template>
                            <div class="sg-machine-row" data-machine-row>
                                <label><span class="sg-sr-only">Machine name</span><input data-machine-field="name" type="text" maxlength="100" placeholder="e.g. Squat rack"></label>
                                <label><span class="sg-sr-only">Count</span><input data-machine-field="count" type="number" min="1" max="1000000" step="1" placeholder="e.g. 4"></label>
                                <label><span class="sg-sr-only">Max weight in kilograms</span><input data-machine-field="max_weight_kg" type="number" min="0" max="1000000" step="0.01" placeholder="e.g. 500"></label>
                                <button class="sg-remove-machine" type="button" data-remove-machine aria-label="Remove machine row">&times;</button>
                            </div>
                        </template>
                        <div class="sg-machine-actions">
                            <button class="sg-add-machine" type="button" data-add-machine><svg class="icon"><use href="#sg-plus"></use></svg>Add machine</button>
                            <small>Add each machine with its quantity and maximum load.</small>
                        </div>
                    </div>
                    <div class="sg-calibrated">
                        <div class="sg-subheading"><div><strong>Calibrated Steel Plate Inventory</strong><span>CALIBRATED KG <i></i> LBS STEEL</span></div></div>
                        <div class="sg-plate-content">
                            <div><span>CALIBRATED BRANDS VERIFIED</span><div class="sg-brand-chips"><label><input type="checkbox" name="calibrated_brands[]" value="eleiko"<?= $listChecked($calibratedBrands, 'eleiko') ?>> ELEIKO</label><label><input type="checkbox" name="calibrated_brands[]" value="ivanko"<?= $listChecked($calibratedBrands, 'ivanko') ?>> IVANKO</label><label><input type="checkbox" name="calibrated_brands[]" value="rogue-kg"<?= $listChecked($calibratedBrands, 'rogue-kg') ?>> ROGUE KG</label><label><input type="checkbox" name="calibrated_brands[]" value="hansu"<?= $listChecked($calibratedBrands, 'hansu') ?>> HANSU</label></div></div>
                            <label class="sg-total-kg">TOTAL CALIBRATED WEIGHT AVAILABLE<input type="number" name="calibrated_weight_kg" value="<?= $e($fieldDefault('calibrated_weight_kg', '18450')) ?>" min="0"><span>KG</span></label>
                            <label class="sg-tolerance">SCALE WEIGHT TOLERANCE CERTIFICATION<select name="scale_tolerance"><option value="10g"<?= $fieldSelected('scale_tolerance', '10g', '10g') ?>>±10g Certified</option><option value="25g"<?= $fieldSelected('scale_tolerance', '25g') ?>>±25g Certified</option><option value="uncertified"<?= $fieldSelected('scale_tolerance', 'uncertified') ?>>Not yet certified</option></select></label>
                        </div>
                    </div>
                </section>

                <section class="sg-panel sg-section" id="culture-codes">
                    <div class="sg-section-heading">
                        <div class="sg-section-number"><svg class="icon"><use href="#sg-check"></use></svg></div>
                        <div><span>SECTION 03 // ETHOS AUDIT</span><h2>Culture, Chalk, &amp; Music Protocols</h2></div>
                        <b class="sg-neutral-badge">LIFTER FREEDOM</b>
                    </div>
                    <div class="sg-culture-grid">
                        <fieldset><legend>Chalk Protocol</legend><label><input type="checkbox" name="chalk_protocol[]" value="raw-chalk-barrels"<?= $listChecked($chalkProtocol, 'raw-chalk-barrels') ?>> Raw Powder Chalk Barrels Provided Everywhere (Free)</label><label><input type="checkbox" name="chalk_protocol[]" value="byo-chalk"<?= $listChecked($chalkProtocol, 'byo-chalk') ?>> Chalk Allowed (Bring Your Own Block)</label><label><input type="checkbox" name="chalk_protocol[]" value="liquid-only"<?= $listChecked($chalkProtocol, 'liquid-only') ?>> Liquid Chalk Only (Requires Flag Explanation)</label></fieldset>
                        <fieldset><legend>Deadlift Drop Allowance</legend><label><input type="checkbox" name="deadlift_policy[]" value="drops-permitted"<?= $listChecked($deadliftPolicy, 'drops-permitted') ?>> Deadlift Drops Permitted from Lockout without Warning</label><label><input type="checkbox" name="deadlift_policy[]" value="ammonia-permitted"<?= $listChecked($deadliftPolicy, 'ammonia-permitted') ?>> Ammonia / Smelling Salts Permitted on Lifting Platform</label><label><input type="checkbox" name="deadlift_policy[]" value="barefoot-encouraged"<?= $listChecked($deadliftPolicy, 'barefoot-encouraged') ?>> Barefoot / Deadlift Slippers Encouraged</label></fieldset>
                    </div>
                </section>

                <p class="sg-sr-only" id="sg-preview-note">Drafts and submissions are saved to your account.</p>
                <div class="sg-actions">
                    <span><svg class="icon"><use href="#sg-clock"></use></svg>Drafts and submissions are stored.</span>
                    <button class="sg-save-button" type="submit" name="intent" value="draft" aria-describedby="sg-preview-note"<?= empty($isAuthenticated) ? ' disabled' : '' ?>>Save Draft</button>
                    <button class="sg-submit-button" type="submit" name="intent" value="publish" aria-describedby="sg-preview-note"<?= empty($isAuthenticated) ? ' disabled' : '' ?>><svg class="icon"><use href="#sg-check"></use></svg>Submit Sanctuary for Peer Audit <small>(+250 Karma)</small></button>
                </div>
            </div>

            <aside class="sg-sidebar">
                <section class="sg-side-card sg-criteria">
                    <div class="sg-side-heading"><h2><svg class="icon"><use href="#sg-warning"></use></svg>Sanctuary Criteria</h2><b>ZERO FLUFF</b></div>
                    <p>IronPulse rejects commercial health clubs, boutique fitness studios, and facilities that restrict raw powerlifting or Olympic lifting.</p>
                    <ul>
                        <li><svg class="icon"><use href="#sg-check"></use></svg><span><b>Calibrated Steel or Deep Dish:</b> Must house minimum 1,500kg of certified competition plates.</span></li>
                        <li><svg class="icon"><use href="#sg-check"></use></svg><span><b>Chalk is Sacred:</b> Pure block chalk allowed without penalty or plastic container policing.</span></li>
                        <li><svg class="icon"><use href="#sg-check"></use></svg><span><b>Unrestricted Deadlift Drops:</b> No complaints regarding iron acoustics on drop decks.</span></li>
                        <li class="sg-criterion-warning"><svg class="icon"><use href="#sg-warning"></use></svg><span><b>Immediate Rejection:</b> Smith-machine-only facilities, Planet Fitness, or anti-grunt policies.</span></li>
                    </ul>
                </section>

                <section class="sg-side-card sg-recent-submissions">
                    <h2><svg class="icon"><use href="#sg-shield"></use></svg>Recent submissions <i></i></h2>
                    <?php foreach ($recentGymSubmissions as $submission): ?>
                        <article>
                            <strong><?= htmlspecialchars((string) $submission['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <b><?= htmlspecialchars((string) $submission['facilityType'], ENT_QUOTES, 'UTF-8') ?></b>
                            <small><?= htmlspecialchars((string) $submission['location'], ENT_QUOTES, 'UTF-8') ?></small>
                            <span><?= htmlspecialchars((string) $submission['equipment'], ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                    <?php endforeach; ?>
                </section>

                <section class="sg-side-card sg-rewards">
                    <span><svg class="icon"><use href="#sg-trophy"></use></svg>AUDITOR REWARDS</span>
                    <h2>Unlisted Sanctuary Bounty</h2>
                    <p>Submitting verified facilities accumulates Auditor Karma. Reach Tier-1 to unlock official spotter credentials, test calibrated bars before retail drops, and claim meet-day gear vouchers.</p>
                    <div><small>NEXT AUDITOR LEVEL</small><strong>Master Field Inspector <b>750 / 1000 PTS</b></strong></div>
                </section>
            </aside>
        </form>
    </div>
</main>

<?php
require __DIR__ . '/components/footer.html.php';
?>
<div class="sg-mobile-action-bar">
    <button class="sg-save-button" type="submit" form="submit-gym-form" name="intent" value="draft" aria-describedby="sg-preview-note"<?= empty($isAuthenticated) ? ' disabled' : '' ?>>▣ Draft</button>
    <button class="sg-submit-button" type="submit" form="submit-gym-form" name="intent" value="publish" aria-describedby="sg-preview-note"<?= empty($isAuthenticated) ? ' disabled' : '' ?>><svg class="icon"><use href="#sg-check"></use></svg>Submit Sanctuary <small>+250</small></button>
</div>
<?php
require __DIR__ . '/components/mobile-nav.html.php';
?>
