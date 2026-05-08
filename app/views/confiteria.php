<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confitería - Reserva Salas Cine</title>
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="app-screen confiteria-screen">
    <?php
    $activeNav = 'confiteria';
    require __DIR__ . '/partials/header.php';
    ?>

    <main class="cartelera-shell confiteria-shell">
        <h1 class="cartelera-title">Confitería 🍿</h1>
        
        <div class="page-messages" aria-live="polite">
            <p class="notice notice-info">
                <strong>¡Próximamente!</strong> Nuestra tienda en línea estará disponible muy pronto. Por ahora, te invitamos a conocer nuestro delicioso catálogo.
            </p>
        </div>

        <div class="combo-grid">
            
            <article class="combo-card">
                <div class="combo-icon" aria-hidden="true">🍿🥤</div>
                <h3>Combo Clásico</h3>
                <p class="combo-desc">Cabritas medianas + 1 Bebida mediana.</p>
                <p class="combo-price">$6.500</p>
                <button disabled class="combo-btn">Agregar pronto 🛒</button>
            </article>

            <article class="combo-card">
                <div class="combo-icon" aria-hidden="true">🍿🥤🥤</div>
                <h3>Combo Doble</h3>
                <p class="combo-desc">Cabritas grandes + 2 Bebidas medianas.</p>
                <p class="combo-price">$9.000</p>
                <button disabled class="combo-btn">Agregar pronto 🛒</button>
            </article>

            <article class="combo-card">
                <div class="combo-icon" aria-hidden="true">🌭🥤</div>
                <h3>Nachos Cine</h3>
                <p class="combo-desc">Nachos grandes con salsa de queso + 1 Bebida.</p>
                <p class="combo-price">$7.500</p>
                <button disabled class="combo-btn">Agregar pronto 🛒</button>
            </article>

            <article class="combo-card">
                <div class="combo-icon" aria-hidden="true">🍫🍬</div>
                <h3>Dulce Mix</h3>
                <p class="combo-desc">Selección de chocolates surtidos y gomitas.</p>
                <p class="combo-price">$4.000</p>
                <button disabled class="combo-btn">Agregar pronto 🛒</button>
            </article>

            <article class="combo-card">
                <div class="combo-icon" aria-hidden="true">🥤</div>
                <h3>Bebida Individual</h3>
                <p class="combo-desc">Bebida mediana (500cc).</p>
                <p class="combo-price">$2.500</p>
                <button disabled class="combo-btn">Agregar pronto 🛒</button>
            </article>

            <article class="combo-card">
                <div class="combo-icon" aria-hidden="true">🍿</div>
                <h3>Cabritas Grandes</h3>
                <p class="combo-desc">Balde gigante de tus cabritas favoritas.</p>
                <p class="combo-price">$4.500</p>
                <button disabled class="combo-btn">Agregar pronto 🛒</button>
            </article>

        </div>
    </main>

    <script src="assets/js/app.js" defer></script>
</body>
</html>