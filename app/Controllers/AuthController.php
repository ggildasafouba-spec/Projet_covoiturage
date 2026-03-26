<?php

require_once __DIR__ . '/../Models/User.php';

class AuthController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (
                !isset($_POST['csrf'], $_SESSION['csrf']) ||
                !hash_equals($_SESSION['csrf'], $_POST['csrf'])
            ) {
                $_SESSION['error'] = 'Session invalide, veuillez réessayer.';
                header('Location: /Projet_covoiturage/public/?action=login');
                exit;
            }

            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($email === '' || $password === '') {
                $_SESSION['error'] = 'Veuillez remplir tous les champs.';
                header('Location: /Projet_covoiturage/public/?action=login');
                exit;
            }

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                unset($_SESSION['error']);

                $_SESSION['success'] = 'Connexion réussie.';
                header('Location: /Projet_covoiturage/public/');
                exit;
            }

            $_SESSION['error'] = 'Identifiants invalides.';
            header('Location: /Projet_covoiturage/public/?action=login');
            exit;
        }

        require __DIR__ . '/../Views/auth/login.php';
    }

    public function register(): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (
                !isset($_POST['csrf'], $_SESSION['csrf']) ||
                !hash_equals($_SESSION['csrf'], $_POST['csrf'])
            ) {
                $errors[] = 'Session invalide, veuillez réessayer.';
            }

            $firstname = trim($_POST['firstname'] ?? '');
            $lastname = trim($_POST['lastname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $confirmPassword = trim($_POST['confirm_password'] ?? '');

            if ($firstname === '') {
                $errors[] = 'Le prénom est obligatoire.';
            }

            if ($lastname === '') {
                $errors[] = 'Le nom est obligatoire.';
            }

            if ($email === '') {
                $errors[] = 'L’email est obligatoire.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'L’email est invalide.';
            }

            if ($phone === '') {
                $errors[] = 'Le téléphone est obligatoire.';
            }

            if ($password === '') {
                $errors[] = 'Le mot de passe est obligatoire.';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
            }

            if ($confirmPassword === '') {
                $errors[] = 'La confirmation du mot de passe est obligatoire.';
            } elseif ($password !== $confirmPassword) {
                $errors[] = 'Les mots de passe ne correspondent pas.';
            }

            $userModel = new User();

            if ($email !== '' && $userModel->findByEmail($email)) {
                $errors[] = 'Cet email est déjà utilisé.';
            }

            if (empty($errors)) {
                $ok = $userModel->create([
                    'firstname' => $firstname,
                    'lastname'  => $lastname,
                    'email'     => $email,
                    'phone'     => $phone,
                    'password'  => password_hash($password, PASSWORD_DEFAULT),
                    'role'      => 'USER'
                ]);

                if ($ok) {
                    $_SESSION['success'] = 'Inscription réussie. Vous pouvez vous connecter.';
                    header('Location: /Projet_covoiturage/public/?action=login');
                    exit;
                }

                $errors[] = 'Impossible de créer le compte.';
            }
        }

        require __DIR__ . '/../Views/auth/register.php';
    }

    public function profile(): void
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['error'] = 'Veuillez vous connecter.';
            header('Location: /Projet_covoiturage/public/?action=login');
            exit;
        }

        $user = $_SESSION['user'];

        require __DIR__ . '/../Views/auth/profile.php';
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: /Projet_covoiturage/public/?action=login');
        exit;
    }
}