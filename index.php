<?php
$page = $_GET['page'] ?? 'accueil';

switch ($page) {
  case 'vehicules':
    require __DIR__ . '/controller/VehiculeController.php';
    break;

  case 'reservation':
    require __DIR__ . '/controller/ReservationController.php';
    break;

  case 'success':
    require __DIR__ . '/controller/ReservationController.php';
    showSuccess();
    break;

  default:
    require __DIR__ . '/controller/AccueilController.php';
    break;
}
