<?php

session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/TripController.php';
require_once __DIR__ . '/../app/Controllers/AdminController.php';

$action = $_GET['action'] ?? 'home';

$authController  = new AuthController();
$tripController  = new TripController();
$adminController = new AdminController();

try {
    switch ($action) {
        case 'home':
            $tripController->index();
            break;

        case 'login':
            $authController->login();
            break;

        case 'register':
            $authController->register();
            break;

        case 'logout':
            $authController->logout();
            break;

        case 'profile':
            $authController->profile();
            break;

        case 'createTrip':
            $tripController->create();
            break;

        case 'storeTrip':
            $tripController->store();
            break;

        case 'editTrip':
            $tripController->edit();
            break;

        case 'updateTrip':
            $tripController->update();
            break;

        case 'deleteTrip':
            $tripController->delete();
            break;

        case 'reserveTrip':
            $tripController->reserve();
            break;

        case 'myReservations':
            $tripController->myReservations();
            break;

        case 'cancelReservation':
            $tripController->cancelReservation();
            break;

        case 'admin':
            $adminController->dashboard();
            break;

        case 'adminUsers':
            $adminController->users();
            break;

        case 'adminTrips':
            $adminController->trips();
            break;

        case 'adminAgencies':
            $adminController->agencies();
            break;

        case 'createAgency':
            $adminController->agencyForm();
            break;

        case 'editAgency':
            $adminController->agencyForm();
            break;

        case 'saveAgency':
            $adminController->saveAgency();
            break;

        case 'deleteAgency':
            $adminController->deleteAgency();
            break;

        default:
            http_response_code(404);
            require __DIR__ . '/../app/Views/errors/404.php';
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Erreur serveur</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}