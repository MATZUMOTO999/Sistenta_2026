<?php require __DIR__ . '/../layouts/header.php'; ?>
<style>
    .store-product-placeholder {
        align-items: center;
        background: #f1f3f5;
        color: #64748b;
        display: flex;
        font-size: 3rem;
        height: 190px;
        justify-content: center;
    }

    .store-product-card {
        height: 100%;
    }

    .store-product-description {
        color: #6c757d;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        min-height: 3rem;
        overflow: hidden;
    }
</style>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <div id="carouselExampleCaption" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <img src="<?= BASE_URL ?>/assets/images/media/sm-3.jpg" alt="Productos de la tienda" class="d-block img-fluid">
                    <div class="carousel-caption d-none d-md-block">
                        <h3 class="text-white">Descubre nuestros productos</h3>
                        <p>Encuentra productos disponibles y revisa sus precios.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?= BASE_URL ?>/assets/images/media/sm-4.jpg" alt="Productos destacados" class="d-block img-fluid">
                    <div class="carousel-caption d-none d-md-block">
                        <h3 class="text-white">Productos destacados</h3>
                        <p>Conoce los productos más vendidos.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?= BASE_URL ?>/assets/images/media/sm-5.jpg" alt="Catálogo de la tienda" class="d-block img-fluid">
                    <div class="carousel-caption d-none d-md-block">
                        <h3 class="text-white">Compra en nuestra tienda</h3>
                        <p>Explora el catálogo disponible.</p>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleCaption" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleCaption" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
</div> <!-- end col -->

<section class="mt-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-1">Productos en venta</h2>
            <p class="text-muted mb-0">Precios, disponibilidad y ventas por producto.</p>
        </div>
    </div>

    <?php if (empty($productos)): ?>
        <div class="alert alert-info" role="status">
            No hay productos activos con stock disponible en este momento.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($productos as $producto): ?>
                <div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
                    <article class="card store-product-card shadow-sm">
                        <div class="store-product-placeholder" aria-hidden="true">
                            <i class="mdi mdi-package-variant"></i>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <span class="badge badge-light align-self-start mb-2">
                                <?= htmlspecialchars((string) $producto['categoria_nombre'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <h5 class="card-title">
                                <?= htmlspecialchars((string) $producto['nombre'], ENT_QUOTES, 'UTF-8') ?>
                            </h5>
                            <p class="store-product-description">
                                <?= htmlspecialchars((string) ($producto['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p class="h4 text-primary mb-2">
                                S/ <?= number_format((float) $producto['precio_venta'], 2, '.', ',') ?>
                            </p>
                            <p class="small text-muted mb-1">
                                Stock disponible: <?= (int) $producto['stock_actual'] ?>
                            </p>
                            <p class="small text-muted mb-0">
                                Ventas: <?= (int) $producto['ventas_realizadas'] ?>
                                <span class="mx-1">|</span>
                                Unidades vendidas: <?= (int) $producto['unidades_vendidas'] ?>
                            </p>
                            <form action="<?= BASE_URL ?>/tienda/carrito/agregar" method="post" class="mt-3">
                                <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="producto_id" value="<?= (int) $producto['id'] ?>">
                                <input type="hidden" name="cantidad" value="1">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="mdi mdi-cart-plus"></i> Agregar al carrito
                                </button>
                            </form>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>