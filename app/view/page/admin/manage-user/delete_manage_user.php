<?php
require_once "../../../../controllers/UserController.php";

header('Content-Type: application/json');

try {
    $id = $_GET['id'] ?? null;
    if (!$id) throw new Exception("ID tidak ditemukan");

    $userCtrl = new UserController();
    $userCtrl->deleteData($id);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false]);
}
