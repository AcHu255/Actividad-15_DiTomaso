<?php
// Verificar si el usuario está logueado
$user_logged_in = isset($_SESSION['user_id']);
$user_name = $user_logged_in ? $_SESSION['user_name'] : '';
?>
<!-- Header -->
<header class="header">
    <div class="nav-container">
        <div class="logo">
            <h2 class="logo-title">FlyNet</h2>
        </div>
        <nav class="nav-menu">
            <a href="index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Inicio</a>
            <a href="index.php#paquetes" class="nav-item">Paquetes</a>

            <a href="autos.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'autos.php' ? 'active' : ''; ?>">Autos</a>
           
        </nav>
        <div class="auth-buttons">
            <?php if ($user_logged_in): ?>
                <div class="user-info">
                    <span>Hola, <?php echo htmlspecialchars($user_name); ?></span>
                </div>
                <a href="logout.php" class="btn btn-secondary" onclick="return confirm('¿Estás seguro que deseas cerrar sesión?')">Cerrar sesión</a>
            <?php else: ?>
                <a href="#" class="btn btn-secondary" onclick="openModal('loginModal')" id="loginBtn">Iniciar Sesión</a>
                <a href="#" class="btn btn-primary" onclick="openModal('registerModal')">Registro</a>
            <?php endif; ?>
            <a href="carrito.php" class="cart-icon" id="cartIcon">
                🛒
                <span class="cart-count" id="cartCount">0</span>
            </a>
        </div>
        <div class="pending-orders-container">
            <button id="pendingOrdersIcon" class="pending-orders-btn">
                <span class="pending-orders-icon">🕒</span>
                <span id="pendingOrdersBadge" class="pending-orders-badge" style="display:none;"></span>
            </button>
        </div>
    </div>
</header> 