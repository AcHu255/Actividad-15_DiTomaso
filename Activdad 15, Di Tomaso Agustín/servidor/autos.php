<?php
session_start();
require_once 'database.php';

// Verificar si el usuario está logueado
$user_logged_in = isset($_SESSION['user_id']);
$user_name = $user_logged_in ? $_SESSION['user_name'] : '';

// Array de autos disponibles
$autos = [
    // Económicos
    [
        'id' => 1,
        'nombre' => 'Auto Económicos',
        'categoria' => 'Económico',
        'precio_dia' => 25,
        'imagen' => 'assets/images/autos/gol.jpg',
        'descripcion' => 'Ideal para viajes urbanos, económico y eficiente en combustible.',
        'caracteristicas' => ['4 pasajeros', 'Aire acondicionado', 'Radio CD', 'Dirección asistida']
    ],
    [
        'id' => 6,
        'nombre' => 'Auto Económicos',
        'categoria' => 'Económico',
        'precio_dia' => 23,
        'imagen' => 'assets/images/autos/kwid.jpg',
        'descripcion' => 'Compacto, ideal para ciudad y fácil de estacionar.',
        'caracteristicas' => ['4 pasajeros', 'Aire acondicionado', 'Bluetooth', 'Bajo consumo']
    ],
    [
        'id' => 7,
        'nombre' => 'Auto Económicos',
        'categoria' => 'Económico',
        'precio_dia' => 22,
        'imagen' => 'assets/images/autos/mobi.jpg',
        'descripcion' => 'Eficiente y práctico para recorridos urbanos.',
        'caracteristicas' => ['4 pasajeros', 'Aire acondicionado', 'USB', 'Compacto']
    ],
    // Sedán
    [
        'id' => 2,
        'nombre' => 'Auto Medianos',
        'categoria' => 'Sedán',
        'precio_dia' => 40,
        'imagen' => 'assets/images/autos/corolla.jpg',
        'descripcion' => 'Sedán confiable y espacioso, perfecto para viajes familiares.',
        'caracteristicas' => ['5 pasajeros', 'Aire acondicionado', 'Bluetooth', 'Cámara de reversa']
    ],
    [
        'id' => 9,
        'nombre' => 'Auto Medianos',
        'categoria' => 'Sedán',
        'precio_dia' => 42,
        'imagen' => 'assets/images/autos/versa.jpg',
        'descripcion' => 'Espacioso y cómodo, ideal para viajes largos.',
        'caracteristicas' => ['5 pasajeros', 'Aire acondicionado', 'Bluetooth', 'Gran baúl']
    ],
    [
        'id' => 10,
        'nombre' => 'Auto Medianos',
        'categoria' => 'Sedán',
        'precio_dia' => 45,
        'imagen' => 'assets/images/autos/elantra.jpg',
        'descripcion' => 'Elegante, seguro y con excelente rendimiento.',
        'caracteristicas' => ['5 pasajeros', 'Aire acondicionado', 'Cámara de reversa', 'Control crucero']
    ],
    // SUV
    [
        'id' => 3,
        'nombre' => 'SUVs',
        'categoria' => 'SUV',
        'precio_dia' => 60,
        'imagen' => 'assets/images/autos/crv.jpg',
        'descripcion' => 'SUV versátil con amplio espacio y excelente rendimiento.',
        'caracteristicas' => ['7 pasajeros', 'Aire acondicionado', 'GPS', 'Control de tracción']
    ],
    [
        'id' => 12,
        'nombre' => 'SUVs',
        'categoria' => 'SUV',
        'precio_dia' => 65,
        'imagen' => 'assets/images/autos/rav4.jpg',
        'descripcion' => 'SUV robusto, ideal para aventuras y viajes largos.',
        'caracteristicas' => ['5 pasajeros', 'Aire acondicionado', 'GPS', 'Tracción 4x4']
    ],
    [
        'id' => 13,
        'nombre' => 'SUVs',
        'categoria' => 'SUV',
        'precio_dia' => 68,
        'imagen' => 'assets/images/autos/compass.jpg',
        'descripcion' => 'Versátil, seguro y con gran espacio interior.',
        'caracteristicas' => ['5 pasajeros', 'Aire acondicionado', 'Bluetooth', 'Control de tracción']
    ],
    // Lujo
    [
        'id' => 4,
        'nombre' => 'Auto de Lujo',
        'categoria' => 'Lujo',
        'precio_dia' => 100,
        'imagen' => 'assets/images/autos/cclass.jpg',
        'descripcion' => 'Sedán de lujo con tecnología de punta y máximo confort.',
        'caracteristicas' => ['5 pasajeros', 'Aire acondicionado', 'Sistema de sonido premium', 'Asientos de cuero']
    ],
    [
        'id' => 15,
        'nombre' => 'Auto de Lujo',
        'categoria' => 'Lujo',
        'precio_dia' => 120,
        'imagen' => 'assets/images/autos/bmw5.jpg',
        'descripcion' => 'Lujo, tecnología y confort en cada detalle.',
        'caracteristicas' => ['5 pasajeros', 'Aire acondicionado', 'Asientos de cuero', 'GPS']
    ],
    [
        'id' => 16,
        'nombre' => 'Auto de Lujo',
        'categoria' => 'Lujo',
        'precio_dia' => 130,
        'imagen' => 'assets/images/autos/audi_a6.jpg',
        'descripcion' => 'Elegancia y potencia para una experiencia premium.',
        'caracteristicas' => ['5 pasajeros', 'Aire acondicionado', 'Sistema de sonido premium', 'Cámara 360°']
    ],
    // Deportivo
    [
        'id' => 5,
        'nombre' => 'Auto de Deportivo',
        'categoria' => 'Deportivo',
        'precio_dia' => 200,
        'imagen' => 'assets/images/autos/911.jpg',
        'descripcion' => 'Deportivo de alto rendimiento para una experiencia de conducción única.',
        'caracteristicas' => ['2 pasajeros', 'Aire acondicionado', 'Sistema de sonido premium', 'Modo deportivo']
    ],
    [
        'id' => 18,
        'nombre' => 'Auto de Deportivo',
        'categoria' => 'Deportivo',
        'precio_dia' => 180,
        'imagen' => 'assets/images/autos/mustang.jpg',
        'descripcion' => 'Potencia y diseño icónico para los amantes de la velocidad.',
        'caracteristicas' => ['4 pasajeros', 'Aire acondicionado', 'Modo deportivo', 'Bluetooth']
    ],
    [
        'id' => 19,
        'nombre' => 'Auto de Deportivo',
        'categoria' => 'Deportivo',
        'precio_dia' => 175,
        'imagen' => 'assets/images/autos/camaro.jpg',
        'descripcion' => 'Deportivo de alto rendimiento y gran presencia.',
        'caracteristicas' => ['4 pasajeros', 'Aire acondicionado', 'Sistema de sonido premium', 'Control de tracción']
    ],
];

// Mapeo de categorías a nombres descriptivos
$categoria_nombres = [
    'Económico' => 'Autos Económicos',
    'Sedán' => 'Autos Medianos',
    'SUV' => 'SUVs',
    'Lujo' => 'Autos Lujosos',
    'Deportivo' => 'Autos Deportivos',
];

// Agrupar autos por categoría
$autos_por_categoria = [];
foreach ($autos as $auto) {
    $cat = $auto['categoria'];
    $autos_por_categoria[$cat][] = $auto;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyNet - Alquiler de Autos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        .car-card {
            background: #f7f7f7;
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(44,62,80,0.10);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            padding: 1.5rem 1.5rem 1.2rem 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 340px;
        }
        .car-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 8px 24px rgba(44,62,80,0.16);
        }
        .car-info h3 {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 0.2rem;
            color: #2c3e50;
        }
        .car-category {
            color: #888;
            font-size: 1rem;
            margin-bottom: 0.2rem;
        }
        .car-description {
            color: #222;
            font-size: 1rem;
            margin-bottom: 0.7rem;
        }
        .car-features {
            list-style: none;
            padding: 0;
            margin: 0 0 0.7rem 0;
            color: #666;
            font-size: 0.97rem;
        }
        .car-features li {
            margin: 0.2rem 0;
        }
        .car-price {
            font-size: 1.4rem;
            color: #2c3e50;
            font-weight: bold;
            margin: 0.7rem 0 1.1rem 0;
        }
        .rent-btn {
            background: #ff8800;
            color: white;
            border: none;
            padding: 0.9rem 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            font-size: 1.1rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
            transition: background 0.3s ease;
            box-shadow: 0 2px 8px rgba(44,62,80,0.08);
        }
        .rent-btn:hover {
            background: #e06d00;
        }
        .rent-btn .cart-icon-btn {
            font-size: 1.3rem;
            margin-right: 0.3rem;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <script>
    var userLoggedIn = <?php echo $user_logged_in ? 'true' : 'false'; ?>;
    </script>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Alquiler de Autos</h1>
            <p>Encuentra el vehículo perfecto para tu viaje</p>
        </div>
    </section>

    <!-- Cars Section -->
    <section class="cars-section">
        <div class="section-title">
            <h2>Nuestra Flota</h2>
            <p>Selecciona el vehículo que mejor se adapte a tus necesidades</p>
        </div>
        <?php foreach ($categoria_nombres as $cat_key => $cat_nombre): ?>
            <?php if (!empty($autos_por_categoria[$cat_key])): ?>
                <h2 style="margin-left:2rem; margin-top:2rem; color:#2c3e50;"> <?php echo $cat_nombre; ?> </h2>
                <div class="cars-grid" style="display: flex; flex-wrap: wrap; gap: 2rem; padding: 2rem; max-width: 1200px; margin: 0 auto;">
                    <?php foreach ($autos_por_categoria[$cat_key] as $auto): ?>
                        <div class="car-card" style="flex: 1 1 300px; max-width: 350px; min-width: 250px;">
                            <div class="car-info">
                                <h3><?php echo htmlspecialchars($auto['nombre']); ?></h3>
                                <div class="car-category"><?php echo $cat_nombre; ?></div>
                                <div class="car-description"><?php echo htmlspecialchars($auto['descripcion']); ?></div>
                                <ul class="car-features">
                                    <?php foreach ($auto['caracteristicas'] as $caracteristica): ?>
                                        <li>✓ <?php echo htmlspecialchars($caracteristica); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <div class="car-price">$<?php echo number_format($auto['precio_dia'], 2); ?> / día</div>
                                <button class="rent-btn" onclick="addToCart(<?php echo $auto['id']; ?>, 'auto')">
                                    <span class="cart-icon-btn">🛒</span>Agregar al Carrito
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 FlyNet. Olimpíada Nacional de Programación.</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html> 