<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?error=Debes iniciar sesión para realizar un pago');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: carrito.php');
    exit;
}

try {
    // Obtener el total del carrito
    $stmt = $pdo->prepare("
        SELECT SUM(cantidad * precio_unitario) as total
        FROM carritos
        WHERE usuario_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    $total = $result['total'];

    if (!$total) {
        throw new Exception('El carrito está vacío');
    }

    // Obtener items del carrito
    $stmt = $pdo->prepare("
        SELECT c.*, p.nombre, p.stock
        FROM carritos c
        JOIN paquetes p ON c.paquete_id = p.id
        WHERE c.usuario_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $items = $stmt->fetchAll();

    // Preparar datos del formulario y carrito
    $datos = [
        'formulario' => $_POST,
        'carrito' => $items,
        'total' => $total
    ];

    // Guardar como pedido pendiente
    $stmt = $pdo->prepare("INSERT INTO pedidos_pendientes (usuario_id, datos, estado) VALUES (?, ?, 'pendiente')");
    $stmt->execute([
        $_SESSION['user_id'],
        json_encode($datos, JSON_UNESCAPED_UNICODE)
    ]);
    $pendiente_id = $pdo->lastInsertId();

    // Guardar como pedido confirmado
    $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, estado) VALUES (?, ?, 'confirmado')");
    $stmt->execute([
        $_SESSION['user_id'],
        $total
    ]);
    $pedido_id = $pdo->lastInsertId();

    // Guardar detalles del pedido
    $stmt_det = $pdo->prepare("INSERT INTO pedido_detalles (pedido_id, paquete_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
    foreach ($items as $item) {
        $paquete_id = $item['paquete_id'] > 0 ? $item['paquete_id'] : null;
        if ($paquete_id) {
            $stmt_det->execute([
                $pedido_id,
                $paquete_id,
                $item['cantidad'],
                $item['precio_unitario'],
                $item['cantidad'] * $item['precio_unitario']
            ]);
        }
    }

    // Vaciar el carrito del usuario
    $stmt = $pdo->prepare("DELETE FROM carritos WHERE usuario_id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    // Redirigir a la página de confirmación de pedido
    header('Location: confirmacion-pedido.php?id=' . $pedido_id);
    exit;

} catch (Exception $e) {
    error_log("Error en procesamiento de compra pendiente: " . $e->getMessage());
    header('Location: carrito.php?error=' . urlencode($e->getMessage()));
    exit;
} 