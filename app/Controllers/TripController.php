<?php

require_once __DIR__ . '/../Models/Trip.php';
require_once __DIR__ . '/../Models/Agency.php';
require_once __DIR__ . '/../Core/Auth.php';

class TripController
{
    public function index(): void
    {
        $tripModel = new Trip();

        $departure = $_GET['departure'] ?? '';
        $arrival = $_GET['arrival'] ?? '';
        $date = $_GET['date'] ?? '';

        $agencyModel = new Agency();
        $agencies = $agencyModel->getAll();

        if ($departure !== '' || $arrival !== '' || $date !== '') {
            $trips = $tripModel->search($departure, $arrival, $date);
        } else {
            $trips = $tripModel->getAll();
        }

        $reservedTripIds = [];

        if (isset($_SESSION['user'])) {
            $userId = (int)$_SESSION['user']['id'];

            foreach ($trips as $trip) {
                if ($tripModel->hasUserReserved((int)$trip['id'], $userId)) {
                    $reservedTripIds[] = (int)$trip['id'];
                }
            }
        }

        require __DIR__ . '/../Views/trips/index.php';
    }

    public function create(): void
    {
        Auth::requireLogin();

        $agencyModel = new Agency();
        $agencies = $agencyModel->getAll();

        $user = $_SESSION['user'] ?? null;
        $errors = [];

        require __DIR__ . '/../Views/trips/create.php';
    }

    public function store(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Projet_covoiturage/public/?action=createTrip');
            exit;
        }

        if (
            !isset($_POST['csrf'], $_SESSION['csrf']) ||
            !hash_equals($_SESSION['csrf'], $_POST['csrf'])
        ) {
            $_SESSION['error'] = 'Session invalide, veuillez réessayer.';
            header('Location: /Projet_covoiturage/public/?action=createTrip');
            exit;
        }

        $agencyModel = new Agency();
        $agencies = $agencyModel->getAll();
        $user = $_SESSION['user'] ?? null;

        $departureAgencyId = (int)($_POST['departure_agency_id'] ?? 0);
        $arrivalAgencyId   = (int)($_POST['arrival_agency_id'] ?? 0);
        $departureDatetime = trim($_POST['departure_datetime'] ?? '');
        $arrivalDatetime   = trim($_POST['arrival_datetime'] ?? '');
        $totalPlaces       = (int)($_POST['total_places'] ?? 0);

        $errors = [];

        if ($departureAgencyId <= 0) {
            $errors[] = "L'agence de départ est obligatoire.";
        }

        if ($arrivalAgencyId <= 0) {
            $errors[] = "L'agence d'arrivée est obligatoire.";
        }

        if ($departureAgencyId === $arrivalAgencyId && $departureAgencyId > 0) {
            $errors[] = "L'agence de départ doit être différente de l'agence d'arrivée.";
        }

        if ($departureDatetime === '') {
            $errors[] = "La date de départ est obligatoire.";
        }

        if ($arrivalDatetime === '') {
            $errors[] = "La date d'arrivée est obligatoire.";
        }

        if ($departureDatetime !== '' && $arrivalDatetime !== '') {
            if (strtotime($arrivalDatetime) <= strtotime($departureDatetime)) {
                $errors[] = "La date d'arrivée doit être postérieure à la date de départ.";
            }
        }

        if ($totalPlaces <= 0) {
            $errors[] = "Le nombre total de places doit être supérieur à 0.";
        }

        if (!empty($errors)) {
            require __DIR__ . '/../Views/trips/create.php';
            return;
        }

        $tripModel = new Trip();

        $ok = $tripModel->create([
            'departure_agency_id' => $departureAgencyId,
            'arrival_agency_id'   => $arrivalAgencyId,
            'departure_datetime'  => $departureDatetime,
            'arrival_datetime'    => $arrivalDatetime,
            'total_places'        => $totalPlaces,
            'available_places'    => $totalPlaces,
            'user_id'             => (int)$_SESSION['user']['id']
        ]);

        if ($ok) {
            $_SESSION['success'] = "Trajet créé avec succès.";
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        $errors[] = "Impossible de créer le trajet.";
        require __DIR__ . '/../Views/trips/create.php';
    }

    public function edit(): void
    {
        Auth::requireLogin();

        $id = (int)($_GET['id'] ?? 0);

        $tripModel = new Trip();
        $agencyModel = new Agency();

        $trip = $tripModel->find($id);

        if (!$trip) {
            $_SESSION['error'] = "Trajet introuvable.";
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        if (!Auth::isAdmin() && (int)$trip['user_id'] !== (int)$_SESSION['user']['id']) {
            $_SESSION['error'] = "Accès refusé.";
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        $agencies = $agencyModel->getAll();
        $errors = [];

        require __DIR__ . '/../Views/trips/edit.php';
    }

    public function update(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        if (
            !isset($_POST['csrf'], $_SESSION['csrf']) ||
            !hash_equals($_SESSION['csrf'], $_POST['csrf'])
        ) {
            $_SESSION['error'] = 'Session invalide, veuillez réessayer.';
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);

        $tripModel = new Trip();
        $agencyModel = new Agency();

        $trip = $tripModel->find($id);

        if (!$trip) {
            $_SESSION['error'] = "Trajet introuvable.";
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        if (!Auth::isAdmin() && (int)$trip['user_id'] !== (int)$_SESSION['user']['id']) {
            $_SESSION['error'] = "Accès refusé.";
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        $agencies = $agencyModel->getAll();

        $departureAgencyId = (int)($_POST['departure_agency_id'] ?? 0);
        $arrivalAgencyId   = (int)($_POST['arrival_agency_id'] ?? 0);
        $departureDatetime = trim($_POST['departure_datetime'] ?? '');
        $arrivalDatetime   = trim($_POST['arrival_datetime'] ?? '');
        $totalPlaces       = (int)($_POST['total_places'] ?? 0);
        $availablePlaces   = (int)($_POST['available_places'] ?? 0);

        $errors = [];

        if ($departureAgencyId <= 0) {
            $errors[] = "L'agence de départ est obligatoire.";
        }

        if ($arrivalAgencyId <= 0) {
            $errors[] = "L'agence d'arrivée est obligatoire.";
        }

        if ($departureAgencyId === $arrivalAgencyId && $departureAgencyId > 0) {
            $errors[] = "L'agence de départ doit être différente de l'agence d'arrivée.";
        }

        if ($departureDatetime === '') {
            $errors[] = "La date de départ est obligatoire.";
        }

        if ($arrivalDatetime === '') {
            $errors[] = "La date d'arrivée est obligatoire.";
        }

        if ($departureDatetime !== '' && $arrivalDatetime !== '') {
            if (strtotime($arrivalDatetime) <= strtotime($departureDatetime)) {
                $errors[] = "La date d'arrivée doit être postérieure à la date de départ.";
            }
        }

        if ($totalPlaces <= 0) {
            $errors[] = "Le nombre total de places doit être supérieur à 0.";
        }

        if ($availablePlaces < 0) {
            $errors[] = "Le nombre de places disponibles ne peut pas être négatif.";
        }

        if ($availablePlaces > $totalPlaces) {
            $errors[] = "Les places disponibles ne peuvent pas dépasser le nombre total de places.";
        }

        if (!empty($errors)) {
            $trip = [
                'id' => $id,
                'departure_agency_id' => $departureAgencyId,
                'arrival_agency_id' => $arrivalAgencyId,
                'departure_datetime' => $departureDatetime,
                'arrival_datetime' => $arrivalDatetime,
                'total_places' => $totalPlaces,
                'available_places' => $availablePlaces,
                'user_id' => $_SESSION['user']['id']
            ];

            require __DIR__ . '/../Views/trips/edit.php';
            return;
        }

        $tripModel->update($id, [
            'departure_agency_id' => $departureAgencyId,
            'arrival_agency_id'   => $arrivalAgencyId,
            'departure_datetime'  => $departureDatetime,
            'arrival_datetime'    => $arrivalDatetime,
            'total_places'        => $totalPlaces,
            'available_places'    => $availablePlaces
        ]);

        $_SESSION['success'] = "Trajet modifié.";
        header('Location: /Projet_covoiturage/public/');
        exit;
    }

    public function delete(): void
    {
        Auth::requireLogin();

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = "Trajet invalide.";
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        $tripModel = new Trip();
        $trip = $tripModel->find($id);

        if (!$trip) {
            $_SESSION['error'] = "Trajet introuvable.";
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        if (!Auth::isAdmin() && (int)$trip['user_id'] !== (int)$_SESSION['user']['id']) {
            $_SESSION['error'] = "Accès refusé.";
            header('Location: /Projet_covoiturage/public/');
            exit;
        }

        $tripModel->delete($id);

        $_SESSION['success'] = "Trajet supprimé.";
        header('Location: /Projet_covoiturage/public/');
        exit;
    }

    public function reserve(): void
    {
        Auth::requireLogin();

        $tripId = (int)($_GET['id'] ?? 0);
        $userId = (int)($_SESSION['user']['id'] ?? 0);

        if ($tripId > 0 && $userId > 0) {
            $tripModel = new Trip();
            $result = $tripModel->reserve($tripId, $userId);

            if ($result['success']) {
                $_SESSION['success'] = $result['message'];
            } else {
                $_SESSION['error'] = $result['message'];
            }
        } else {
            $_SESSION['error'] = "Données invalides.";
        }

        header('Location: /Projet_covoiturage/public/');
        exit;
    }

    public function myReservations(): void
    {
        Auth::requireLogin();

        $userId = (int)$_SESSION['user']['id'];

        $tripModel = new Trip();
        $reservations = $tripModel->getUserReservations($userId);

        require __DIR__ . '/../Views/trips/my_reservations.php';
    }

    public function cancelReservation(): void
    {
        Auth::requireLogin();

        $tripId = (int)($_GET['id'] ?? 0);
        $userId = (int)$_SESSION['user']['id'];

        if ($tripId > 0) {
            $tripModel = new Trip();
            $ok = $tripModel->cancelReservation($tripId, $userId);

            if ($ok) {
                $_SESSION['success'] = "Réservation annulée.";
            } else {
                $_SESSION['error'] = "Impossible d'annuler la réservation.";
            }
        } else {
            $_SESSION['error'] = "Réservation invalide.";
        }

        header('Location: /Projet_covoiturage/public/?action=myReservations');
        exit;
    }
}