<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Trip.php';
require_once __DIR__ . '/../Models/Agency.php';

class AdminController
{
    public function dashboard(): void
    {
        Auth::requireAdmin();

        $userModel = new User();
        $tripModel = new Trip();
        $agencyModel = new Agency();

        $userCount = $userModel->countAll();
        $tripCount = $tripModel->countAll();
        $agencyCount = $agencyModel->countAll();

        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function users(): void
    {
        Auth::requireAdmin();

        $userModel = new User();
        $users = $userModel->getAll();

        require __DIR__ . '/../Views/admin/users.php';
    }

    public function trips(): void
    {
        Auth::requireAdmin();

        $tripModel = new Trip();
        $trips = $tripModel->getAll();

        require __DIR__ . '/../Views/admin/trips.php';
    }

    public function agencies(): void
    {
        Auth::requireAdmin();

        $agencyModel = new Agency();
        $agencies = $agencyModel->getAll();

        require __DIR__ . '/../Views/admin/agencies.php';
    }

    public function createAgency(): void
    {
        Auth::requireAdmin();

        $errors = [];
        $agency = ['name' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $agency['name'] = $name;

            if ($name === '') {
                $errors[] = "Le nom de l'agence est obligatoire.";
            }

            if (empty($errors)) {
                $agencyModel = new Agency();
                $agencyModel->create($name);

                $_SESSION['success'] = "Agence créée avec succès.";
                header('Location: /Projet_covoiturage/public/?action=adminAgencies');
                exit;
            }
        }

        require __DIR__ . '/../Views/admin/agency_form.php';
    }

    public function editAgency(): void
    {
        Auth::requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        $agencyModel = new Agency();
        $agency = $agencyModel->find($id);

        if (!$agency) {
            $_SESSION['error'] = "Agence introuvable.";
            header('Location: /Projet_covoiturage/public/?action=adminAgencies');
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $agency['name'] = $name;

            if ($name === '') {
                $errors[] = "Le nom de l'agence est obligatoire.";
            }

            if (empty($errors)) {
                $agencyModel->update($id, $name);

                $_SESSION['success'] = "Agence modifiée avec succès.";
                header('Location: /Projet_covoiturage/public/?action=adminAgencies');
                exit;
            }
        }

        require __DIR__ . '/../Views/admin/agency_form.php';
    }

    public function deleteAgency(): void
    {
        Auth::requireAdmin();

        $id = (int)($_GET['id'] ?? 0);

        if ($id > 0) {
            $agencyModel = new Agency();
            $agencyModel->delete($id);
            $_SESSION['success'] = "Agence supprimée.";
        } else {
            $_SESSION['error'] = "Agence invalide.";
        }

        header('Location: /Projet_covoiturage/public/?action=adminAgencies');
        exit;
    }
}