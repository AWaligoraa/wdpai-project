<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\RegisterUserDTO;
use App\Model\User;
use App\Repository\UserRepository;
use App\ValueObject\Email;
use InvalidArgumentException;
use Throwable;

final class SecurityController extends AppController
{
    public function __construct(private UserRepository $userRepository)
    {
    }

    public function login(): void
    {
        if ($this->isPost()) {
            $emailInput = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            try {
                $email = new Email($emailInput);
            } catch (InvalidArgumentException) {
                $this->render('login', [
                    'pageTitle' => 'Logowanie',
                    'error' => 'Podaj prawidłowy adres e-mail.',
                ]);
                return;
            }

            $user = $this->userRepository->findByEmail($email->value());

            if ($user === null || !password_verify($password, $user->getPasswordHash())) {
                $this->render('login', [
                    'pageTitle' => 'Logowanie',
                    'error' => 'Nieprawidłowy e-mail lub hasło.',
                ]);
                return;
            }

            // Widok dostaje gotowy obiekt User (entity), nie tablicę z bazy.
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'success' => 'Zalogowano jako ' . $user->getName() . '.',
                'user' => $user,
            ]);
            return;
        }

        $this->render('login', [
            'pageTitle' => 'Logowanie',
        ]);
    }

    public function register(): void
    {
        if ($this->isPost()) {
            $dto = RegisterUserDTO::fromArray($_POST);

            try {
                $email = new Email($dto->email);
            } catch (InvalidArgumentException $exception) {
                $this->render('register', [
                    'pageTitle' => 'Rejestracja',
                    'error' => $exception->getMessage(),
                    'dto' => $dto,
                ]);
                return;
            }

            if ($dto->name === '' || $dto->password === '') {
                $this->render('register', [
                    'pageTitle' => 'Rejestracja',
                    'error' => 'Uzupełnij imię i hasło.',
                    'dto' => $dto,
                ]);
                return;
            }

            if ($this->userRepository->findByEmail($email->value()) !== null) {
                $this->render('register', [
                    'pageTitle' => 'Rejestracja',
                    'error' => 'Konto z tym e-mailem już istnieje.',
                    'dto' => $dto,
                ]);
                return;
            }

            $user = new User(
                null,
                $dto->name,
                $email->value(),
                password_hash($dto->password, PASSWORD_DEFAULT),
            );

            try {
                $this->userRepository->save($user);
            } catch (Throwable) {
                $this->render('register', [
                    'pageTitle' => 'Rejestracja',
                    'error' => 'Nie udało się zapisać konta.',
                    'dto' => $dto,
                ]);
                return;
            }

            $this->render('register', [
                'pageTitle' => 'Rejestracja',
                'success' => 'Konto zostało utworzone (id ' . $user->getId() . '). Możesz się zalogować.',
            ]);
            return;
        }

        $this->render('register', [
            'pageTitle' => 'Rejestracja',
        ]);
    }
}
