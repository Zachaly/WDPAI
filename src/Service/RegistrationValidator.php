<?php

declare(strict_types=1);

namespace App\Service;

final class RegistrationValidator
{
    /**
     * @return list<string>
     */
    public function validate(
        string $firstName,
        string $lastName,
        string $description,
        string $city,
        string $handle,
        string $email,
        string $password,
        string $passwordConfirmation,
        bool $termsAccepted,
        bool $csrfTokenValid,
    ): array {
        $errors = [];

        if (!$csrfTokenValid) {
            $errors[] = 'The form has expired. Refresh the page and try again.';
        }

        if ($firstName === '' || !$this->isWithinCharacterLimit($firstName, 100)) {
            $errors[] = 'Enter a first name of up to 100 characters.';
        }

        if ($lastName === '' || !$this->isWithinCharacterLimit($lastName, 100)) {
            $errors[] = 'Enter a last name of up to 100 characters.';
        }

        if (!$this->isWithinCharacterLimit($description, 500)) {
            $errors[] = 'Keep the description to 500 characters or fewer.';
        }

        if (!$this->isWithinCharacterLimit($city, 100)) {
            $errors[] = 'Keep the city to 100 characters or fewer.';
        }

        if (preg_match('/\A[A-Za-z0-9_]{3,30}\z/', $handle) !== 1) {
            $errors[] = 'The handle must be 3–30 characters and contain only letters, numbers, or underscores.';
        }

        if (
            \strlen($email) > 255
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
        ) {
            $errors[] = 'Enter a valid email address.';
        }

        if (
            \strlen($password) < 8
            || \strlen($password) > 72
            || preg_match('/\d/', $password) !== 1
            || preg_match('/[^A-Za-z0-9]/', $password) !== 1
        ) {
            $errors[] = 'Use a password of 8–72 bytes with at least one number and one special character.';
        }

        if ($password !== $passwordConfirmation) {
            $errors[] = 'The passwords do not match.';
        }

        if (!$termsAccepted) {
            $errors[] = 'Accept the registration terms to create an account.';
        }

        return $errors;
    }

    private function isWithinCharacterLimit(string $value, int $limit): bool
    {
        $length = preg_match_all('/./us', $value);

        return $length !== false && $length <= $limit;
    }
}
