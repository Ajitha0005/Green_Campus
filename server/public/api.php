<?php
// Main API entry point
require_once '../config/db.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'login':
        require_once '../controllers/auth.php';
        break;
    case 'energy':
        require_once '../controllers/energy.php';
        break;
    case 'waste':
        require_once '../controllers/waste.php';
        break;
    case 'plantation':
        require_once '../controllers/plantation.php';
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}
?>
