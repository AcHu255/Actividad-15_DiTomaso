<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$pedido_id = (int)$_GET['id'];

try {
    // Obtener información del pedido
    $stmt = $pdo->prepare("
        SELECT p.*, u.nombre as nombre_usuario, u.email
        FROM pedidos p
        JOIN usuarios u ON p.usuario_id = u.id
        WHERE p.id = ? AND p.usuario_id = ?
    ");
    $stmt->execute([$pedido_id, $_SESSION['user_id']]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        throw new Exception('Pedido no encontrado');
    }

    // Obtener detalles del pedido
    $stmt = $pdo->prepare("
        SELECT dp.*, pa.nombre, pa.destino, pa.duracion_dias
        FROM detalles_pedidos dp
        JOIN paquetes pa ON dp.paquete_id = pa.id
        WHERE dp.pedido_id = ?
    ");
    $stmt->execute([$pedido_id]);
    $detalles = $stmt->fetchAll();

} catch (Exception $e) {
    error_log("Error al obtener información del pedido: " . $e->getMessage());
    header('Location: index.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pedido - FlyNet</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .confirmation-container {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 2rem;
        }
        .confirmation-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .confirmation-header h1 {
            color: #003580;
            margin-bottom: 0.5rem;
        }
        .confirmation-header p {
            color: #666;
        }
        .order-details {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .order-details h2 {
            color: #003580;
            margin-bottom: 1rem;
        }
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .info-item {
            background: white;
            padding: 1rem;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .info-item h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .info-item p {
            color: #333;
            font-weight: 500;
        }
        .package-list {
            margin-top: 2rem;
        }
        .package-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        .package-info h3 {
            color: #003580;
            margin-bottom: 0.3rem;
        }
        .package-meta {
            color: #666;
            font-size: 0.9rem;
        }
        .package-price {
            color: #ff6b00;
            font-weight: bold;
        }
        .total-row {
            text-align: right;
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 2px solid #003580;
        }
        .action-buttons {
            text-align: center;
            margin-top: 2rem;
        }
        .action-buttons .btn {
            margin: 0 0.5rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <div class="logo">FlyNet</div>
            <nav class="nav-menu">
                <a href="index.php" class="nav-item">Inicio</a>
                <a href="paquetes.php" class="nav-item">Paquetes</a>
                <a href="vuelos.php" class="nav-item">Vuelos</a>
                <a href="hoteles.php" class="nav-item">Hoteles</a>
                <a href="contacto.php" class="nav-item">Contacto</a>
            </nav>
            <div class="auth-buttons">
                <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
            </div>
        </div>
    </header>

    <div class="confirmation-container">
        <div class="confirmation-header">
            <h1>¡Gracias por tu compra!</h1>
            <p>Tu pedido ha sido procesado exitosamente</p>
        </div>

        <div class="order-details">
            <h2>Detalles del Pedido</h2>
            <div class="order-info">
                <div class="info-item">
                    <h3>Número de Pedido</h3>
                    <p>#<?php echo str_pad($pedido['id'], 8, '0', STR_PAD_LEFT); ?></p>
                </div>
                <div class="info-item">
                    <h3>Fecha</h3>
                    <p><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></p>
                </div>
                <div class="info-item">
                    <h3>Estado</h3>
                    <p><?php echo ucfirst($pedido['estado']); ?></p>
                </div>
                <div class="info-item">
                    <h3>Total</h3>
                    <p>$<?php echo number_format($pedido['total'], 2); ?></p>
                </div>
            </div>

            <div class="package-list">
                <h2>Paquetes Comprados</h2>
                <?php foreach ($detalles as $detalle): ?>
                    <div class="package-item">
                        <div class="package-info">
                            <h3><?php echo htmlspecialchars($detalle['nombre']); ?></h3>
                            <div class="package-meta">
                                Destino: <?php echo ucfirst($detalle['destino']); ?> |
                                Duración: <?php echo $detalle['duracion_dias']; ?> días |
                                Cantidad: <?php echo $detalle['cantidad']; ?>
                            </div>
                        </div>
                        <div class="package-price">
                            $<?php echo number_format($detalle['precio_unitario'] * $detalle['cantidad'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="total-row">
                    Total: $<?php echo number_format($pedido['total'], 2); ?>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
            <a href="paquetes.php" class="btn btn-secondary">Ver más Paquetes</a>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 FlyNet. Olimpíada Nacional de Programación.</p>
    </footer>
</body>
</html> 