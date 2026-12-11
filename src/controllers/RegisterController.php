<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\User;
use App\Repository\UserRepository;
use App\Service\RegistrationValidator;
use DateTimeImmutable;
use DateTimeZone;
use PDOException;

final class RegisterController extends AppController
{
    public function index(): void
    {
        $this->renderPage();
    }

    public function store(): void
    {
        $firstName = trim($this->postString('first_name'));
        $lastName = trim($this->postString('last_name'));
        $description = trim($this->postString('description'));
        $city = trim($this->postString('city'));
        $handle = trim($this->postString('handle'));
        $email = strtolower(trim($this->postString('email')));
        $password = $this->postString('password');
        $passwordConfirmation = $this->postString('password_confirmation');
        $csrfToken = $this->postString('csrfToken');
        $termsAccepted = $this->postString('terms') === '1';

        $formValues = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'description' => $description,
            'city' => $city,
            'handle' => $handle,
            'email' => $email,
        ];
        $csrfTokenValid = $this->isCsrfTokenValid($csrfToken);
        if (!$csrfTokenValid) {
            http_response_code(403);
        }

        $errors = (new RegistrationValidator())->validate(
            firstName: $firstName,
            lastName: $lastName,
            description: $description,
            city: $city,
            handle: $handle,
            email: $email,
            password: $password,
            passwordConfirmation: $passwordConfirmation,
            termsAccepted: $termsAccepted,
            csrfTokenValid: $csrfTokenValid,
        );

        if ($errors !== []) {
            $this->renderPage(
                errors: $errors,
                formValues: $formValues,
                termsAccepted: $termsAccepted,
            );
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $user = new User(
            id: null,
            firstName: $firstName,
            lastName: $lastName,
            handle: strtolower($handle),
            email: $email,
            passwordHash: $passwordHash,
            termsAcceptedAt: new DateTimeImmutable('now', new DateTimeZone('UTC')),
            description: $description,
            city: $city,
        );

        try {
            $users = new UserRepository(Database::connect());
            $users->create($user);
        } catch (PDOException $exception) {
            if (($exception->errorInfo[0] ?? null) !== '23505') {
                throw $exception;
            }

            http_response_code(422);
            $this->renderPage(
                errors: ['An account with this email address or handle already exists.'],
                formValues: $formValues,
                termsAccepted: $termsAccepted,
            );
            return;
        }

        $this->redirect('/login?registered=1');
    }

    private function postString(string $name): string
    {
        $value = $_POST[$name] ?? '';

        return \is_string($value) ? $value : '';
    }

    /**
     * @param list<string> $errors
     * @param array<string, string> $formValues
     */
    private function renderPage(
        ?string $registrationMessage = null,
        array $errors = [],
        array $formValues = [],
        bool $termsAccepted = false,
    ): void {
        $variables = [
            'pageTitle' => 'Athlete Registration — IronPulse',
            'pageDescription' => 'Join the IronPulse strength community with a verified athlete profile.',
            'bodyClass' => 'register-page',
            'pageStylesheets' => ['/css/register.css'],
            'csrfToken' => $this->csrfToken(),
            'errors' => $errors,
            'formValues' => $formValues,
            'termsAccepted' => $termsAccepted,
        ];

        if ($registrationMessage !== null) {
            $variables['registrationMessage'] = $registrationMessage;
        }

        $this->render('register', $variables);
    }
}
