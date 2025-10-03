<?php
session_start();
require_once 'database.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id']) || !isset($_POST['id'])) {
    echo json_encode(['success'=>false]);
    exit;
}
$id = (int)$_POST['id'];
$stmt = $pdo->prepare("DELETE FROM pedidos_pendientes WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
echo json_encode(['success'=>$stmt->rowCount() > 0]); 