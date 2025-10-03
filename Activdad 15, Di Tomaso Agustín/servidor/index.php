<?php
session_start();
require_once 'database.php';

// Verificar si el usuario está logueado
$user_logged_in = isset($_SESSION['user_id']);
$user_name = $user_logged_in ? $_SESSION['user_name'] : '';

// Obtener paquetes destacados
try {
    $stmt = $pdo->query("SELECT * FROM paquetes WHERE destacado = 1 ORDER BY fecha_creacion DESC LIMIT 8");
    $paquetes_destacados = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $paquetes_destacados = [];
    error_log("Error al obtener paquetes: " . $e->getMessage());
}

// Procesar búsqueda si se envió el formulario
$paquetes_busqueda = [];
if ($_POST['search'] ?? false) {
    $destino = $_POST['destination'] ?? '';
    $duracion = $_POST['duration'] ?? '';
    $viajeros = $_POST['travelers'] ?? '';
    $presupuesto = $_POST['budget'] ?? '';
    
    $sql = "SELECT * FROM paquetes WHERE 1=1";
    $params = [];
    
    if (!empty($destino)) {
        $sql .= " AND destino = ?";
        $params[] = $destino;
    }
    
    if (!empty($duracion)) {
        switch ($duracion) {
            case '3-5':
                $sql .= " AND duracion_dias BETWEEN 3 AND 5";
                break;
            case '6-10':
                $sql .= " AND duracion_dias BETWEEN 6 AND 10";
                break;
            case '11-15':
                $sql .= " AND duracion_dias BETWEEN 11 AND 15";
                break;
            case '15+':
                $sql .= " AND duracion_dias > 15";
                break;
        }
    }
    
    if (!empty($presupuesto)) {
        switch ($presupuesto) {
            case '0-500':
                $sql .= " AND precio <= 500";
                break;
            case '500-1000':
                $sql .= " AND precio BETWEEN 500 AND 1000";
                break;
            case '1000-2000':
                $sql .= " AND precio BETWEEN 1000 AND 2000";
                break;
            case '2000+':
                $sql .= " AND precio > 2000";
                break;
        }
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $paquetes_busqueda = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error en búsqueda: " . $e->getMessage());
    }
}

function obtenerColorFondo($nombrePaquete) {
    $nombrePaquete = strtolower($nombrePaquete);
    if (strpos($nombrePaquete, 'parís') !== false || strpos($nombrePaquete, 'francia') !== false) {
        return '#A2C4D8'; // París Romántico (azul claro)
    } elseif (strpos($nombrePaquete, 'tokio') !== false || strpos($nombrePaquete, 'japón') !== false) {
        return '#FFB7C5'; // Tokio Moderno (rosa)
    } elseif (strpos($nombrePaquete, 'nueva york') !== false || strpos($nombrePaquete, 'ee.uu') !== false) {
        return '#B0B7BD'; // Nueva York Clásico (gris azulado)
    } elseif (strpos($nombrePaquete, 'bariloche') !== false) {
        return '#A8D5A0'; // Bariloche Aventura (verde)
    } elseif (strpos($nombrePaquete, 'londres') !== false || strpos($nombrePaquete, 'inglaterra') !== false || strpos($nombrePaquete, 'reino unido') !== false) {
        return '#F08080'; // Londres Histórico (rojo coral)
    } elseif (strpos($nombrePaquete, 'bangkok') !== false || strpos($nombrePaquete, 'tailandia') !== false) {
        return '#FFE066'; // Bangkok Exótico (amarillo)
    } elseif (strpos($nombrePaquete, 'mendoza') !== false) {
        return '#A678A6'; // Mendoza Vinos (morado)
    } elseif (strpos($nombrePaquete, 'roma') !== false || strpos($nombrePaquete, 'italia') !== false) {
        return '#F7C59F'; // Roma Eterna (beige)
    } else {
        return '#fff'; // Color por defecto
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyNet Portal de Paquetes Turísticos</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/img/FlyNet-.ico" type="image/x-icon">
</head>
<body id="inicio">
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Descubre el Mundo</h1>
            <p>Los mejores paquetes turísticos nacionales e internacionales al mejor precio</p>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="search-container">
            <form class="search-form" method="POST" action="">
                <input type="hidden" name="search" value="1">
                <div class="form-group">
                    <label for="destination">Destino</label>
                    <select id="destination" name="destination">
                        <option value="">Seleccionar destino</option>
                        <option value="europa" <?php echo ($_POST['destination'] ?? '') === 'europa' ? 'selected' : ''; ?>>Europa</option>
                        <option value="asia" <?php echo ($_POST['destination'] ?? '') === 'asia' ? 'selected' : ''; ?>>Asia</option>
                        <option value="america" <?php echo ($_POST['destination'] ?? '') === 'america' ? 'selected' : ''; ?>>América</option>
                        <option value="nacional" <?php echo ($_POST['destination'] ?? '') === 'nacional' ? 'selected' : ''; ?>>Nacional</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="duration">Duración</label>
                    <select id="duration" name="duration">
                        <option value="">Cualquier duración</option>
                        <option value="3-5" <?php echo ($_POST['duration'] ?? '') === '3-5' ? 'selected' : ''; ?>>3-5 días</option>
                        <option value="6-10" <?php echo ($_POST['duration'] ?? '') === '6-10' ? 'selected' : ''; ?>>6-10 días</option>
                        <option value="11-15" <?php echo ($_POST['duration'] ?? '') === '11-15' ? 'selected' : ''; ?>>11-15 días</option>
                        <option value="15+" <?php echo ($_POST['duration'] ?? '') === '15+' ? 'selected' : ''; ?>>Más de 15 días</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="travelers">Viajeros</label>
                    <select id="travelers" name="travelers">
                        <option value="1" <?php echo ($_POST['travelers'] ?? '') === '1' ? 'selected' : ''; ?>>1 viajero</option>
                        <option value="2" <?php echo ($_POST['travelers'] ?? '') === '2' ? 'selected' : ''; ?>>2 viajeros</option>
                        <option value="3" <?php echo ($_POST['travelers'] ?? '') === '3' ? 'selected' : ''; ?>>3 viajeros</option>
                        <option value="4+" <?php echo ($_POST['travelers'] ?? '') === '4+' ? 'selected' : ''; ?>>4+ viajeros</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="budget">Presupuesto (USD)</label>
                    <select id="budget" name="budget">
                        <option value="">Sin límite</option>
                        <option value="0-500" <?php echo ($_POST['budget'] ?? '') === '0-500' ? 'selected' : ''; ?>>$0 - $500</option>
                        <option value="500-1000" <?php echo ($_POST['budget'] ?? '') === '500-1000' ? 'selected' : ''; ?>>$500 - $1000</option>
                        <option value="1000-2000" <?php echo ($_POST['budget'] ?? '') === '1000-2000' ? 'selected' : ''; ?>>$1000 - $2000</option>
                        <option value="2000+" <?php echo ($_POST['budget'] ?? '') === '2000+' ? 'selected' : ''; ?>>$2000+</option>
                    </select>
                </div>
                <button type="submit" class="search-btn">Buscar Paquetes</button>
            </form>
        </div>
    </section>

    <!-- Results Section (si hay búsqueda) -->
    <?php if (!empty($paquetes_busqueda)): ?>
    <section class="products-section">
        <div class="section-title">
            <h2>Resultados de Búsqueda</h2>
            <p>Encontramos <?php echo count($paquetes_busqueda); ?> paquetes que coinciden con tu búsqueda</p>
        </div>
        <div class="products-grid">
            <?php foreach ($paquetes_busqueda as $paquete): ?>
                <div class="product-card" style="background-color: <?php echo obtenerColorFondo($paquete['nombre']); ?>;">
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($paquete['nombre']); ?></h3>
                        <p class="product-destination"><?php echo ucfirst(htmlspecialchars($paquete['destino'])); ?></p>
                        <p class="product-duration"><?php echo $paquete['duracion_dias']; ?> días</p>
                        <p class="product-description"><?php echo htmlspecialchars(substr($paquete['descripcion'], 0, 100)); ?>...</p>
                        <div class="product-price">$<?php echo number_format($paquete['precio'], 2); ?></div>
                        <button class="add-to-cart-btn" onclick="addToCart(<?php echo $paquete['id']; ?>)">
                            <span class="cart-icon-btn">🛒</span>Agregar al Carrito
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Products Section -->
    <section class="products-section" id="paquetes">
        <div class="section-title">
            <h2>Paquetes Destacados</h2>
            <p>Descubre nuestras mejores ofertas seleccionadas especialmente para ti</p>
        </div>
        <div class="products-grid">
            <?php foreach ($paquetes_destacados as $paquete): ?>
                <div class="product-card" style="background-color: <?php echo obtenerColorFondo($paquete['nombre']); ?>;">
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($paquete['nombre']); ?></h3>
                        <p class="product-destination"><?php echo ucfirst(htmlspecialchars($paquete['destino'])); ?></p>
                        <p class="product-duration"><?php echo $paquete['duracion_dias']; ?> días</p>
                        <p class="product-description"><?php echo htmlspecialchars(substr($paquete['descripcion'], 0, 100)); ?>...</p>
                        <div class="product-price">$<?php echo number_format($paquete['precio'], 2); ?></div>
                        <button class="add-to-cart-btn" onclick="addToCart(<?php echo $paquete['id']; ?>)">
                            <span class="cart-icon-btn">🛒</span>Agregar al Carrito
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Carrito de Compras</h3>
            <button class="close-cart" id="closeCart">×</button>
        </div>
        <div class="cart-content" id="cartContent">
            <div class="empty-cart">Tu carrito está vacío</div>
        </div>
    </div>

    <!-- Login Modal -->
    <?php if (!$user_logged_in): ?>
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('loginModal')">&times;</button>
            <h2>Iniciar Sesión</h2>
            <form action="login.php" method="POST" autocomplete="off">
                <input type="email" name="email" placeholder="Correo electrónico" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <button type="submit" class="login-btn">Entrar</button>
            </form>
            <p>¿No tienes cuenta? <a href="#" onclick="switchModal('loginModal','registerModal')">Regístrate</a></p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Modal de Registro -->
    <div class="modal" id="registerModal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('registerModal')">&times;</button>
            <h2>Registro</h2>
            <form action="registro.php" method="POST" autocomplete="off">
                <input type="text" name="nombre" placeholder="Nombre completo" required>
                <input type="email" name="email" placeholder="Correo electrónico" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <input type="password" name="confirm_password" placeholder="Confirmar contraseña" required>
                <button type="submit" class="login-btn">Registrarse</button>
            </form>
            <p>¿Ya tienes cuenta? <a href="#" onclick="switchModal('registerModal','loginModal')">Inicia sesión</a></p>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 FlyNet.</p>
    </footer>

    <!-- Dark Mode Toggle -->
    <button id="darkModeToggle" class="dark-mode-toggle" title="Cambiar modo">
        <span class="moon">🌙</span>
        <span class="sun">☀️</span>
    </button>

    <script>
        const userLoggedIn = <?php echo $user_logged_in ? 'true' : 'false'; ?>;
        // Scroll suave para los enlaces de navegación
        document.querySelectorAll('a.nav-item[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href').substring(1);
                const target = document.getElementById(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
    <script src="assets/js/script.js"></script>
    <div id="cartToast" class="cart-toast"></div>
</body>
</html>