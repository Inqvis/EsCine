<?php 
// 1. Lógica PHP al principio
$categorias = [
    'POP CORN' => [
        ['id' => 1, 'nombre' => 'Pop Corn Grande', 'precio' => 8.50, 'img' => 'assets/img/confiteria/popcorn.png'],
        ['id' => 2, 'nombre' => 'Pop Corn Mediano', 'precio' => 6.00, 'img' => 'assets/img/confiteria/popcorn.png']
    ],
    'BEBIDAS' => [
        ['id' => 3, 'nombre' => 'Bebida Grande', 'precio' => 4.50, 'img' => 'assets/img/confiteria/bebida.png'],
        ['id' => 4, 'nombre' => 'Bebida Mediana', 'precio' => 3.50, 'img' => 'assets/img/confiteria/bebida.png']
    ]
];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confitería - Reserva Salas Cine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.css">
</head>

<body class="app-screen confiteria-screen">

<?php 
include __DIR__ . '/partials/header.php'; 
?>

<main class="container my-5">
    <h1 class="text-center mb-5 fw-bold" style="color: #fff; letter-spacing: 2px;">CONFITERÍA</h1>

    <div class="row">
        <div class="col-lg-8">
            <?php foreach ($categorias as $categoria => $productos): ?>
                <h3 class="text-white border-bottom border-secondary pb-2 mb-4"><?php echo $categoria; ?></h3>
                <div class="row mb-5">
                    <?php foreach ($productos as $p): ?>
                        <div class="col-md-6 mb-4">
                            <div class="confiteria-card">
                                <div class="confiteria-card-img-container">
                                    <img src="<?php echo $p['img']; ?>" class="confiteria-card-img" alt="<?php echo $p['nombre']; ?>">
                                </div>
                                
                                <div>
                                    <h5 class="confiteria-card-title"><?php echo $p['nombre']; ?></h5>
                                    <p class="confiteria-card-price">$<?php echo number_format($p['precio'], 2); ?></p>
                                </div>
                                
                                <div class="mt-auto">
                                    <div class="confiteria-qty-container">
                                        <button class="confiteria-qty-btn qty-minus" data-id="<?php echo $p['id']; ?>">-</button>
                                        <span class="confiteria-qty-display item-qty-display" data-id="<?php echo $p['id']; ?>">1</span>
                                        <button class="confiteria-qty-btn qty-plus" data-id="<?php echo $p['id']; ?>">+</button>
                                    </div>
                                    
                                    <button class="confiteria-btn-agregar btn-agregar" 
                                            data-id="<?php echo $p['id']; ?>" 
                                            data-nombre="<?php echo $p['nombre']; ?>" 
                                            data-precio="<?php echo $p['precio']; ?>">
                                        AGREGAR
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-lg-4">
            <div class="confiteria-card sticky-top" style="top: 20px; padding: 0;">
                <div class="text-center py-3 border-bottom border-secondary">
                    <h4 class="mb-0 fw-bold">MI PEDIDO</h4>
                </div>
                
                <div id="cart-items-list" class="p-3" style="min-height: 200px; max-height: 400px; overflow-y: auto;">
                    <p class="text-muted text-center mt-4">No hay productos seleccionados</p>
                </div>
                
                <div class="p-3 bg-black bg-opacity-25 rounded-bottom">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fs-5">TOTAL</span>
                        <span class="fs-4 fw-bold text-warning">$<span id="cart-total-display">0.00</span></span>
                    </div>
                    <button id="btn-pay" class="confiteria-btn-agregar py-3 fs-5" disabled>
                        PAGAR
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js" defer></script>

</body>
</html>