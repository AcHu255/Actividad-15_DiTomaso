<?php
session_start();
require_once 'database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para usar el carrito']);
    exit;
}

$action = $_POST['action'] ?? '';
$usuario_id = $_SESSION['user_id'];
$tipo = $_POST['tipo'] ?? 'paquete';
$paquete_id = (int)($_POST['paquete_id'] ?? 0);
$cantidad = (int)($_POST['cantidad'] ?? 1);

switch ($action) {
    case 'add':
        if ($tipo === 'auto') {
            // Buscar el auto en la tabla autos
            $auto_id = $paquete_id;
            $stmt = $pdo->prepare("SELECT * FROM autos WHERE id = ? AND activo = 1");
            $stmt->execute([$auto_id]);
            $auto = $stmt->fetch();
            if (!$auto) {
                echo json_encode(['success' => false, 'message' => 'Auto no encontrado']);
                exit;
            }
            $precio = $auto['precio_dia'];
            
            // Verificar si ya existe ese auto exacto en el carrito
            $stmt = $pdo->prepare("SELECT id, cantidad FROM carritos WHERE usuario_id = ? AND paquete_id = ?");
            $stmt->execute([$usuario_id, -$auto_id]);
            $carrito_item = $stmt->fetch();
            
            if ($carrito_item) {
                $nueva_cantidad = $carrito_item['cantidad'] + $cantidad;
                $stmt = $pdo->prepare("UPDATE carritos SET cantidad = ? WHERE id = ?");
                $stmt->execute([$nueva_cantidad, $carrito_item['id']]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO carritos (usuario_id, paquete_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
                $stmt->execute([$usuario_id, -$auto_id, $cantidad, $precio]);
            }
            echo json_encode(['success' => true, 'message' => 'Auto agregado al carrito']);
            exit;
        }
        if ($paquete_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Paquete inválido']);
            exit;
        }
        try {
            $stmt = $pdo->prepare("SELECT precio, stock FROM paquetes WHERE id = ? AND activo = 1");
            $stmt->execute([$paquete_id]);
            $paquete = $stmt->fetch();
            if (!$paquete) {
                echo json_encode(['success' => false, 'message' => 'Paquete no encontrado']);
                exit;
            }
            if ($paquete['stock'] < $cantidad) {
                echo json_encode(['success' => false, 'message' => 'Stock insuficiente']);
                exit;
            }
            $stmt = $pdo->prepare("SELECT id, cantidad FROM carritos WHERE usuario_id = ? AND paquete_id = ?");
            $stmt->execute([$usuario_id, $paquete_id]);
            $carrito_item = $stmt->fetch();
            if ($carrito_item) {
                $nueva_cantidad = $carrito_item['cantidad'] + $cantidad;
                $stmt = $pdo->prepare("UPDATE carritos SET cantidad = ? WHERE id = ?");
                $stmt->execute([$nueva_cantidad, $carrito_item['id']]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO carritos (usuario_id, paquete_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
                $stmt->execute([$usuario_id, $paquete_id, $cantidad, $paquete['precio']]);
            }
            echo json_encode(['success' => true, 'message' => 'Paquete agregado al carrito']);
        } catch (PDOException $e) {
            error_log("Error al agregar al carrito: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error del sistema']);
        }
        break;
    case 'get':
        try {
            $stmt = $pdo->prepare("
                SELECT c.id, c.cantidad, c.precio_unitario, c.paquete_id
                FROM carritos c 
                WHERE c.usuario_id = ?
            ");
            $stmt->execute([$usuario_id]);
            $items = $stmt->fetchAll();
            $total = 0;
            $result_items = [];
            foreach ($items as $item) {
                if ($item['paquete_id'] < 0) {
                    // Es un auto
                    $auto_id = abs($item['paquete_id']);
                    $stmt2 = $pdo->prepare("SELECT nombre, descripcion, categoria, precio_dia FROM autos WHERE id = ?");
                    $stmt2->execute([$auto_id]);
                    $a = $stmt2->fetch();
                    if ($a) {
                        $nombre = $a['nombre'];
                        $descripcion = $a['descripcion'];
                        $imagen_url = '';
                        $destino = $a['categoria'];
                        $duracion_dias = '';
                    } else {
                        $nombre = 'Auto';
                        $descripcion = '';
                        $imagen_url = '';
                        $destino = '';
                        $duracion_dias = '';
                    }
                } else {
                    // Es un paquete
                    $stmt2 = $pdo->prepare("SELECT nombre, descripcion, imagen_url, destino, duracion_dias FROM paquetes WHERE id = ?");
                    $stmt2->execute([$item['paquete_id']]);
                    $p = $stmt2->fetch();
                    $nombre = $p['nombre'] ?? 'Paquete';
                    $descripcion = $p['descripcion'] ?? '';
                    $imagen_url = $p['imagen_url'] ?? '';
                    $destino = $p['destino'] ?? '';
                    $duracion_dias = $p['duracion_dias'] ?? '';
                }
                $subtotal = $item['cantidad'] * $item['precio_unitario'];
                $total += $subtotal;
                $result_items[] = [
                    'id' => $item['id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'imagen_url' => $imagen_url,
                    'destino' => $destino,
                    'duracion_dias' => $duracion_dias,
                    'subtotal' => $subtotal
                ];
            }
            echo json_encode([
                'success' => true, 
                'items' => $result_items, 
                'total' => $total,
                'count' => count($result_items)
            ]);
        } catch (PDOException $e) {
            error_log("Error al obtener carrito: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error del sistema']);
        }
        break;
    case 'remove':
        $carrito_id = (int)($_POST['carrito_id'] ?? 0);
        try {
            $stmt = $pdo->prepare("DELETE FROM carritos WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$carrito_id, $usuario_id]);
            echo json_encode(['success' => true, 'message' => 'Item eliminado del carrito']);
        } catch (PDOException $e) {
            error_log("Error al eliminar del carrito: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error del sistema']);
        }
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        break;
} 