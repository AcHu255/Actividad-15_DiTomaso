<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?error=Debes iniciar sesión para ver tu carrito');
    exit;
}

$usuario_id = $_SESSION['user_id'];
$email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

// Obtener productos del carrito
$stmt = $pdo->prepare("
    SELECT c.id as carrito_id, c.cantidad, c.precio_unitario, c.paquete_id
    FROM carritos c
    WHERE c.usuario_id = ?
");
$stmt->execute([$usuario_id]);
$items = $stmt->fetchAll();

// Armar los datos de cada item (auto o paquete)
$carrito_items = [];
$total = 0;
foreach ($items as $item) {
    if ($item['paquete_id'] < 0) {
        // Es un auto
        $auto_id = abs($item['paquete_id'] + 1000);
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
    $carrito_items[] = [
        'carrito_id' => $item['carrito_id'],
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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito - FlyNet</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cart-page-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .cart-item-row {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #eee;
            margin-bottom: 1rem;
        }
        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 1rem;
        }
        .cart-item-info {
            flex: 1;
        }
        .cart-item-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .cart-item-meta {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .cart-item-desc {
            color: #666;
            font-size: 0.9rem;
        }
        .cart-item-actions {
            text-align: right;
        }
        .cart-item-price {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .cart-remove-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
        }
        .cart-total-row {
            text-align: right;
            font-size: 1.2rem;
            font-weight: bold;
            margin: 2rem 0;
        }
        .btn-disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.7);
            justify-content: center;
            align-items: center;
            overflow: auto;
        }
        .paymodal-content {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 32px rgba(0,0,0,0.18);
            padding: 2.5rem 2rem;
            max-width: 500px;
            width: 95vw;
            max-height: 90vh;
            overflow-y: auto;
            margin: 2rem auto;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        /* Modo oscuro para el modal de pago */
        body.dark-mode .paymodal-content {
            background: #232323;
            color: #f5f5f5;
            box-shadow: 0 4px 32px rgba(0,0,0,0.35);
        }
        body.dark-mode .paymodal-content input,
        body.dark-mode .paymodal-content select {
            background: #181818;
            color: #f5f5f5;
            border: 1px solid #444;
        }
        body.dark-mode .paymodal-content label {
            color: #b6e0ff;
        }
        body.dark-mode .paymodal-title {
            color: #b6e0ff;
        }
        body.dark-mode .paymodal-content button,
        body.dark-mode .paymodal-content .btn-primary {
            background: #003580;
            color: #fff;
        }
        body.dark-mode .paymodal-content button:hover,
        body.dark-mode .paymodal-content .btn-primary:hover {
            background: #0051a8;
        }
        @media (max-width: 600px) {
            .paymodal-content {
                padding: 1.2rem 0.5rem;
                max-width: 98vw;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="cart-page-container">
        <h2>Mi Carrito</h2>
        <?php if (empty($carrito_items)): ?>
            <p>Tu carrito está vacío.</p>
            <div class="cart-total-row" id="cartTotalRow">
                Total: $<?php echo number_format($total, 2); ?>
            </div>
            <div style="text-align:center; margin-top:2rem;">
                <button class="btn btn-primary btn-disabled" style="font-size:1.1rem; padding:0.8rem 2.2rem;" disabled>Método de pago</button>
            </div>
        <?php else: ?>
            <div id="cartItemsList">
            <?php foreach ($carrito_items as $item): ?>
                <div class="cart-item-row" data-carrito-id="<?php echo $item['carrito_id']; ?>">
                    <!-- <img src="<?php echo htmlspecialchars($item['imagen_url'] ?: 'assets/img/default-package.jpg'); ?>" class="cart-item-img" alt="<?php echo htmlspecialchars($item['nombre']); ?>"> -->
                    <div class="cart-item-info">
                        <div class="cart-item-title"><?php echo htmlspecialchars($item['nombre']); ?></div>
                        <div class="cart-item-meta">
                            Destino: <?php echo ucfirst(htmlspecialchars($item['destino'])); ?><?php if ($item['duracion_dias']): ?> | Duración: <?php echo $item['duracion_dias']; ?> días<?php endif; ?>
                        </div>
                        <div class="cart-item-desc"><?php echo htmlspecialchars($item['descripcion']); ?></div>
                    </div>
                    <div class="cart-item-actions">
                        <div class="cart-item-price">$<?php echo number_format($item['precio_unitario'], 2); ?> x <?php echo $item['cantidad']; ?></div>
                        <button type="button" class="cart-remove-btn" onclick="removeCartItem(<?php echo $item['carrito_id']; ?>)">Eliminar</button>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <div class="cart-total-row" id="cartTotalRow">
                Total: $<?php echo number_format($total, 2); ?>
            </div>
            <div style="text-align:right; margin-top:2rem;">
                <button class="btn btn-primary" style="font-size:1.1rem; padding:0.8rem 2.2rem;" onclick="openModal('paymentModal')">Método de pago</button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal de Pago -->
    <div class="modal" id="paymentModal">
        <div class="paymodal-content">
            <button class="paymodal-close" onclick="closeModal('paymentModal')">&times;</button>
            <h2 class="paymodal-title">Finalizar Compra</h2>
            <form id="paymodalForm" action="procesar-pago.php" method="POST" autocomplete="off">
                <!-- Step 2: Email -->
                <div class="paystep" id="paystep-2">
                    <h3>¿A dónde enviamos tus vouchers?</h3>
                    <div class="paymodal-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly required>
                    </div>
                    <div class="paymodal-group">
                        <label for="email_confirm">Confirmá tu email</label>
                        <input type="email" id="email_confirm" name="email_confirm" value="<?php echo htmlspecialchars($email); ?>" readonly required>
                    </div>
                </div>
                <!-- Step 4: Método de pago y tarjeta -->
                <div class="paystep" id="paystep-4">
                    <h3>¿Cómo querés pagar?</h3>
                    <div class="paymodal-group">
                        <label>Método de pago</label>
                        <div class="paymodal-radio">
                            <label><input type="radio" name="metodo_pago" value="credito" required> Tarjeta de crédito</label>
                            <label><input type="radio" name="metodo_pago" value="debito"> Tarjeta de débito/prepaga</label>
                        </div>
                    </div>
                    <div class="paymodal-group">
                        <label for="numero_tarjeta">Número de tarjeta</label>
                        <input type="text" id="numero_tarjeta" name="numero_tarjeta" maxlength="19" placeholder="XXXX XXXX XXXX XXXX" required pattern="\\d{4} \\d{4} \\d{4} \\d{4}|\\d{16}" inputmode="numeric">
                    </div>
                    <div class="paymodal-row">
                        <div class="paymodal-group">
                            <label for="vencimiento">Vencimiento</label>
                            <input type="text" id="vencimiento" name="vencimiento" placeholder="MM/AA" maxlength="5" required pattern="\\d{2}/\\d{2}" inputmode="numeric">
                        </div>
                        <div class="paymodal-group">
                            <label for="codigo_seguridad">Cód. Seguridad</label>
                            <input type="text" id="codigo_seguridad" name="codigo_seguridad" maxlength="4" required pattern="\\d*" inputmode="numeric">
                        </div>
                    </div>
                    <div class="paymodal-group">
                        <label for="titular_tarjeta">Titular de la tarjeta</label>
                        <input type="text" id="titular_tarjeta" name="titular_tarjeta" placeholder="Como figura en la tarjeta" required>
                    </div>
                    <div class="paymodal-group">
                        <label for="dni_tarjeta">DNI</label>
                        <input type="text" id="dni_tarjeta" name="dni_tarjeta" placeholder="Ej.: 12345678" required maxlength="10" pattern="\\d*" inputmode="numeric">
                    </div>
                    <div class="paymodal-group">
                        <label>Sexo</label>
                        <div class="paymodal-radio">
                            <label><input type="radio" name="sexo_tarjeta" value="Femenino" required> Femenino</label>
                            <label><input type="radio" name="sexo_tarjeta" value="Masculino"> Masculino</label>
                        </div>
                    </div>
                </div>
                <!-- Step 5: Facturación -->
                <div class="paystep" id="paystep-5">
                    <h3>¿A nombre de quién emitimos la factura?</h3>
                    <div class="paymodal-row">
                        <div class="paymodal-group">
                            <label for="situacion_fiscal">Situación fiscal</label>
                            <select id="situacion_fiscal" name="situacion_fiscal" required>
                                <option value="Consumidor Final">Consumidor Final</option>
                                <option value="Responsable Inscripto">Responsable Inscripto</option>
                                <option value="Monotributista">Monotributista</option>
                            </select>
                        </div>
                        <div class="paymodal-group">
                            <label for="razon_social">Nombre o razón social</label>
                            <input type="text" id="razon_social" name="razon_social" placeholder="Ej.: Juan Pérez" required>
                        </div>
                        <div class="paymodal-group">
                            <label for="cuil">CUIL</label>
                            <input type="text" id="cuil" name="cuil" placeholder="Ej.: 20123456786" required maxlength="13" pattern="\\d*" inputmode="numeric">
                        </div>
                    </div>
                    <div class="paymodal-row">
                        <div class="paymodal-group">
                            <label for="provincia">Provincia</label>
                            <select id="provincia" name="provincia" required>
                                <option value="">Selecciona una provincia</option>
                                <option value="Buenos Aires">Buenos Aires</option>
                                <option value="Catamarca">Catamarca</option>
                                <option value="Chaco">Chaco</option>
                                <option value="Chubut">Chubut</option>
                                <option value="Córdoba">Córdoba</option>
                                <option value="Corrientes">Corrientes</option>
                                <option value="Entre Ríos">Entre Ríos</option>
                                <option value="Formosa">Formosa</option>
                                <option value="Jujuy">Jujuy</option>
                                <option value="La Pampa">La Pampa</option>
                                <option value="La Rioja">La Rioja</option>
                                <option value="Mendoza">Mendoza</option>
                                <option value="Misiones">Misiones</option>
                                <option value="Neuquén">Neuquén</option>
                                <option value="Río Negro">Río Negro</option>
                                <option value="Salta">Salta</option>
                                <option value="San Juan">San Juan</option>
                                <option value="San Luis">San Luis</option>
                                <option value="Santa Cruz">Santa Cruz</option>
                                <option value="Santa Fe">Santa Fe</option>
                                <option value="Santiago del Estero">Santiago del Estero</option>
                                <option value="Tierra del Fuego">Tierra del Fuego</option>
                                <option value="Tucumán">Tucumán</option>
                            </select>
                        </div>
                        <div class="paymodal-group">
                            <label for="ciudad">Ciudad</label>
                            <input type="text" id="ciudad" name="ciudad" required>
                        </div>
                    </div>
                    <div class="paymodal-row">
                        <div class="paymodal-group">
                            <label for="calle">Calle</label>
                            <input type="text" id="calle" name="calle" required>
                        </div>
                        <div class="paymodal-group">
                            <label for="numero">Número</label>
                            <input type="text" id="numero" name="numero" required maxlength="6" pattern="\\d*" inputmode="numeric">
                        </div>
                        <div class="paymodal-group">
                            <label for="piso">Piso</label>
                            <input type="text" id="piso" name="piso">
                        </div>
                        <div class="paymodal-group">
                            <label for="depto">Depto.</label>
                            <input type="text" id="depto" name="depto">
                        </div>
                    </div>
                </div>
                <!-- Step 6: Confirmación -->
                <div class="paystep" id="paystep-6">
                    <h3>Antes de finalizar revisá los datos ingresados</h3>
                    <div class="paymodal-summary" id="paymodalSummary"></div>
                    <div class="paymodal-group">
                        <label><input type="checkbox" id="condiciones" name="condiciones" required> Leí y acepto las <a href="#" target="_blank">condiciones de compra</a>, <a href="#" target="_blank">políticas de privacidad</a> y <a href="#" target="_blank">políticas de cambios y cancelaciones</a>.</label>
                    </div>
                </div>
                <div class="paymodal-nav">
                    <button type="button" class="paymodal-btn" id="paymodalPrev">Anterior</button>
                    <button type="button" class="paymodal-btn paymodal-btn-next" id="paymodalNext">Siguiente</button>
                    <button type="submit" class="paymodal-btn paymodal-btn-submit" id="paymodalSubmit" onclick="return enviarPaymodalForm(event)">Comprar</button>
                </div>
            </form>
        </div>
    </div>

   

    <script src="assets/js/script.js"></script>
    <script>
    // Eliminar producto del carrito vía AJAX
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.cart-remove-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var row = btn.closest('.cart-item-row');
                var carritoId = row.getAttribute('data-carrito-id');
                fetch('carrito-ajax.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=remove&carrito_id=' + carritoId
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        row.remove();
                        // Actualizar total
                        fetch('carrito-ajax.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: 'action=get'
                        })
                        .then(res => res.json())
                        .then(data2 => {
                            document.getElementById('cartTotalRow').innerHTML = 'Total: $' + (data2.total ? data2.total.toLocaleString() : '0.00');
                            if (typeof updateCartCount === 'function') updateCartCount();
                            // Si ya no hay items, mostrar mensaje vacío y redirigir al inicio
                            if (!data2.items || data2.items.length === 0) {
                                document.getElementById('cartItemsList').innerHTML = '<p>Tu carrito está vacío.</p>';
                                setTimeout(function() {
                                    window.location.href = 'index.php';
                                }, 1200);
                            }
                        });
                    }
                });
            });
        });
    });

    // Actualizar el total en el modal de pago cuando se abra o cambie el carrito
    function updatePaymentModalTotal() {
        fetch('carrito-ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=get'
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && typeof data.total !== 'undefined') {
                const btn = document.getElementById('finalizarCompraBtn');
                if (btn) {
                    btn.textContent = 'Finalizar Compra $' + (data.total ? Number(data.total).toLocaleString('es-AR', {minimumFractionDigits:2, maximumFractionDigits:2}) : '0.00');
                }
            }
        });
    }

    // Abrir modal y actualizar total
    function openModal(id) {
        var modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'flex';
            if (id === 'paymentModal') {
                updatePaymentModalTotal();
            }
        }
    }

    function enviarPaymodalForm(e) {
        var form = document.getElementById('paymodalForm');
        if (!form) return false;
        // Validar el paso actual usando la misma lógica JS
        var steps = Array.from(document.querySelectorAll('.paystep'));
        var currentStep = steps.findIndex(s => s.classList.contains('active'));
        if (typeof validateStep === 'function' && !validateStep(currentStep)) {
            e.preventDefault();
            return false;
        }
        // Si es válido, enviar el formulario
        form.submit();
        return true;
    }
    </script>
     <footer class="footer">
        <p>&copy; 2025 FlyNet. Olimpíada Nacional de Programación.</p>
    </footer>
</body>
</html>