<?php
session_start();
require_once 'database.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

// Pedidos pendientes
$stmt = $pdo->prepare("SELECT id, estado, fecha_creacion, datos FROM pedidos_pendientes WHERE usuario_id = ? AND estado = 'pendiente' ORDER BY fecha_creacion DESC");
$stmt->execute([$_SESSION['user_id']]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as &$row) {
    $datos = json_decode($row['datos'], true);
    $row['nombre'] = ($datos['formulario']['nombres'] ?? '') . ' ' . ($datos['formulario']['apellidos'] ?? '');
    $row['total'] = $datos['total'] ?? 0;
    $row['destino'] = isset($datos['carrito'][0]['destino']) ? $datos['carrito'][0]['destino'] : '';
    $row['paquete'] = isset($datos['carrito'][0]['nombre']) ? $datos['carrito'][0]['nombre'] : '';
    $row['tipo'] = 'pendiente';
    $row['fecha'] = $row['fecha_creacion'];
}
unset($row);

// Pedidos confirmados
$stmt = $pdo->prepare("SELECT p.id, p.estado, p.fecha_pedido as fecha, p.total, d.paquete_id, d.cantidad, d.precio_unitario, pa.nombre as paquete, pa.destino FROM pedidos p JOIN pedido_detalles d ON p.id = d.pedido_id JOIN paquetes pa ON d.paquete_id = pa.id WHERE p.usuario_id = ? AND p.estado = 'confirmado' ORDER BY p.fecha_pedido DESC");
$stmt->execute([$_SESSION['user_id']]);
$confirmados = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($confirmados as &$row) {
    $row['tipo'] = 'confirmado';
    // Puedes agregar más datos si lo deseas
}
unset($row);

// Unir ambos
$result = array_merge($rows, $confirmados);
echo json_encode($result); 