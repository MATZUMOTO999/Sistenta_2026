<?php require __DIR__ . '/../layouts/header.php'; ?>
<style>
    .store-product-grid {
        display: grid;
        gap: 1.5rem;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    }

    .store-carousel-container {
        margin: 0 auto;
        max-width: 800px;
        width: 100%;
    }

    .store-carousel-frame {
        aspect-ratio: 800 / 533;
        overflow: hidden;
        position: relative;
        width: 100%;
    }

    .store-carousel-image {
        height: 100%;
        object-fit: cover;
        width: 100%;
    }

    .store-product-media {
        align-items: center;
        background: #f1f3f5;
        display: flex;
        height: 280px;
        justify-content: center;
        overflow: hidden;
    }

    .store-product-placeholder {
        color: #64748b;
        font-size: 3rem;
    }

    .store-product-image {
        height: 100%;
        object-fit: contain;
        width: 100%;
    }

    .store-product-card {
        height: 100%;
    }

    .store-products-section {
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.76), rgba(255, 255, 255, 0.76)),
            url("<?= BASE_URL ?>/img/fondo.jpg");
        background-position: center;
        background-size: cover;
        border-radius: 0.5rem;
        padding: 1.5rem;
    }

    .store-product-title {
        min-height: 3rem;
    }

    .store-product-description {
        color: #6c757d;
        line-height: 1.5;
        min-height: 4.5rem;
    }

    @media (max-width: 575.98px) {
        .store-product-grid {
            grid-template-columns: 1fr;
        }

        .store-product-media {
            height: 240px;
        }

        .store-products-section {
            padding: 1rem;
        }
    }
</style>

<?php if (empty($soloOfertas) && empty($categoria)): ?>
<div class="store-carousel-container">
    <div id="carouselExampleCaption" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner" role="listbox">
            <div class="carousel-item active">
                <div class="store-carousel-frame">
                    <img src="<?= BASE_URL ?>/img/inicio.jfif" alt="Inicio de la tienda" class="store-carousel-image">
                </div>
            </div>
            <div class="carousel-item">
                <div class="store-carousel-frame">
                    <img src="<?= BASE_URL ?>/img/fondo.jpg" alt="Productos destacados" class="store-carousel-image">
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
<?php endif; ?>

<section class="store-products-section mt-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <?php
            $tituloCatalogo = $categoria['nombre'] ?? (!empty($soloOfertas) ? 'Ofertas especiales' : 'Productos en venta');
            $descripcionCatalogo = $categoria['descripcion']
                ?? (!empty($soloOfertas)
                    ? 'Promociones vigentes; el precio de oferta también se aplica al carrito.'
                    : 'Precios, disponibilidad y ventas por producto.');
            ?>
            <h2 class="mb-1"><?= htmlspecialchars((string) $tituloCatalogo, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted mb-0">
                <?= htmlspecialchars((string) $descripcionCatalogo, ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
        <?php if (!empty($categoria)): ?>
            <a href="<?= BASE_URL ?>/tienda/categorias" class="btn btn-outline-primary mt-2">
                Todas las categorías
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($productos)): ?>
        <div class="alert alert-info" role="status">
            <?= !empty($categoria)
                ? 'Esta categoría todavía no tiene productos disponibles.'
                : (!empty($soloOfertas)
                    ? 'No hay ofertas activas en este momento.'
                    : 'No hay productos activos con stock disponible en este momento.') ?>
        </div>
    <?php else: ?>
        <div class="store-product-grid">
            <?php foreach ($productos as $producto): ?>
                <article class="card store-product-card shadow-sm">
                    <?php $imagenPrincipal = trim((string) ($producto['imagen_principal'] ?? '')); ?>
                    <div class="store-product-media">
                        <?php if ($imagenPrincipal !== ''): ?>
                            <img
                                class="store-product-image"
                                src="<?= htmlspecialchars(BASE_URL . '/' . ltrim($imagenPrincipal, '/'), ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars((string) $producto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy">
                        <?php else: ?>
                            <i class="store-product-placeholder mdi mdi-package-variant" aria-hidden="true"></i>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge badge-light">
                                <?= htmlspecialchars((string) $producto['categoria_nombre'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <?php if (!empty($producto['tiene_oferta'])): ?>
                                <span class="badge badge-danger ml-1">Oferta</span>
                            <?php endif; ?>
                        </div>
                        <h5 class="card-title store-product-title">
                            <?= htmlspecialchars((string) $producto['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </h5>
                        <p class="store-product-description">
                            <?= htmlspecialchars((string) ($producto['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <?php if (!empty($producto['tiene_oferta'])): ?>
                            <p class="mb-0 text-muted">
                                <del>S/ <?= number_format((float) $producto['precio_regular'], 2, '.', ',') ?></del>
                            </p>
                            <p class="h4 text-danger mb-2">
                                S/ <?= number_format((float) $producto['precio_final'], 2, '.', ',') ?>
                            </p>
                        <?php else: ?>
                            <p class="h4 text-primary mb-2">
                                S/ <?= number_format((float) $producto['precio_regular'], 2, '.', ',') ?>
                            </p>
                        <?php endif; ?>
                        <p class="small text-muted mb-1">
                            Stock disponible: <?= (int) $producto['stock_actual'] ?>
                        </p>
                        <p class="small text-muted mb-0">
                            Ventas: <?= (int) $producto['ventas_realizadas'] ?>
                            <span class="mx-1">|</span>
                            Unidades vendidas: <?= (int) $producto['unidades_vendidas'] ?>
                        </p>
                        <form action="<?= BASE_URL ?>/tienda/carrito/agregar" method="post" class="mt-auto pt-3">
                            <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="producto_id" value="<?= (int) $producto['id'] ?>">
                            <input type="hidden" name="cantidad" value="1">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="mdi mdi-cart-plus"></i> Agregar al carrito
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>