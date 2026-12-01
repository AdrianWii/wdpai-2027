<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UsersRepository;

final class SecurityController extends AppController
{
    public function login(): void
    {
        $usersRepository = new UsersRepository();

        if($this->isPost()) {
            $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $token = (string) ($_POST['csrf_token'] ?? '');

            if (!$this->isCsrfTokenValid($token)) {
                http_response_code(403);
                $this->render('login', [
                    'pageTitle' => 'Logowanie',
                    'csrfToken' => $this->csrfToken(),
                    'errors' => ['Formularz wygasł. Odśwież stronę.'],
                ]);
                return;
            }
            
            $user = $usersRepository->findByEmail($email);

            if ($user === null || !password_verify($password, $user['password_hash'])) {
                $this->render('login', [
                    'pageTitle' => 'Logowanie',
                    'csrfToken' => $this->csrfToken(),
                    'errors' => ['Nieprawidłowy e-mail lub hasło.'],
                    'email' => $email,
                ]);
                return;
            }

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_email'] = (string) $user['email'];
            $_SESSION['user_name'] = (string) ($user['full_name'] ?: $user['username']);
            $_SESSION['logged_in_at'] = time();

            $this->redirect('/projects');
        }

        $this->render('login', [
            'pageTitle' => 'Logowanie',
            'csrfToken' => $this->csrfToken(),
        ]);
        return;
    }

    
    public function register(): void
    {
        $usersRepository = new UsersRepository();

        if($this->isPost()){

            $username = trim((string) ($_POST['username'] ?? ''));
            $fullName = trim((string) ($_POST['full_name'] ?? ''));
            $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $confirmation = (string) ($_POST['confirm_password'] ?? '');
            $token = (string) ($_POST['csrf_token'] ?? '');

            $errors = [];

            if (!$this->isCsrfTokenValid($token)) {
                http_response_code(403);
                $errors[] = 'Formularz wygasł. Odśwież stronę.';
            }
            if ($username === '' || strlen($username) > 50) {
                $errors[] = 'Podaj nazwę użytkownika do 50 znaków.';
            }
            $isEmailValid = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;

            if (!$isEmailValid) {
                $errors[] = 'Podaj poprawny adres e-mail.';
            }
            if (mb_strlen($password) < 8) {
                $errors[] = 'Hasło musi mieć co najmniej 8 znaków.';
            }
            if ($password !== $confirmation) {
                $errors[] = 'Hasła nie są takie same.';
            }
            if ($isEmailValid && $usersRepository->findByEmail($email) !== null) {
                $errors[] = 'Konto dla tego adresu już istnieje.';
            }

            if ($errors !== []) {
                $this->render('register', [
                    'pageTitle' => 'Rejestracja',
                    'csrfToken' => $this->csrfToken(),
                    'errors' => $errors,
                ]);
                return;
            }
            
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $usersRepository->create(
                username: $username,
                email: $email,
                passwordHash: $passwordHash,
                fullName: $fullName !== '' ? $fullName : null,
            );

            $this->redirect('/login');
        }

        $this->render('register', [
            'pageTitle' => 'Rejestracja',
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        header('Location: /login', true, 302);
    }
}
