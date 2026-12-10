<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Carrito de compras</h2>
        <p class="text-muted mb-0">Revisa los productos y cantidades antes de confirmar tu pedido.</p>
    </div>
    <a class="btn btn-outline-secondary mt-2 mt-md-0" href="<?= BASE_URL ?>/tienda">
        <i class="mdi mdi-arrow-left"></i> Seguir comprando
    </a>
</div>

<?php if (empty($lineas)): ?>
    <div class="alert alert-info" role="status">
        Tu carrito está vacío.
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-lg-8">
            <?php foreach ($lineas as $linea): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-5">
                                <span class="badge badge-light mb-2">
                                    <?= htmlspecialchars((string) $linea['categoria_nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <h5 class="mb-1"><?= htmlspecialchars((string) $linea['nombre'], ENT_QUOTES, 'UTF-8') ?></h5>
                                <?php if (!empty($linea['tiene_oferta'])): ?>
                                    <span class="text-muted"><del>S/ <?= number_format((float) $linea['precio_regular'], 2, '.', ',') ?></del></span>
                                    <strong class="text-danger ml-1">S/ <?= number_format((float) $linea['precio_venta'], 2, '.', ',') ?> por unidad</strong>
                                <?php else: ?>
                                    <span class="text-muted">S/ <?= number_format((float) $linea['precio_venta'], 2, '.', ',') ?> por unidad</span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 mt-3 mt-md-0">
                                <!-- La cantidad solo se puede editar si el producto y su stock siguen disponibles. -->
                                <?php if ($linea['disponible']): ?>
                                    <form action="<?= BASE_URL ?>/tienda/carrito/actualizar" method="post" class="d-flex align-items-center">
                                        <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="producto_id" value="<?= (int) $linea['id'] ?>">
                                        <label class="sr-only" for="cantidad-<?= (int) $linea['id'] ?>">Cantidad</label>
                                        <input
                                            class="form-control form-control-sm mr-2"
                                            type="number"
                                            id="cantidad-<?= (int) $linea['id'] ?>"
                                            name="cantidad"
                                            min="1"
                                            max="<?= (int) $linea['stock_actual'] ?>"
                                            value="<?= (int) $linea['cantidad'] ?>"
                                            required>
                                        <button class="btn btn-sm btn-outline-primary" type="submit">Actualizar</button>
                                    </form>
                                    <small class="text-muted">Stock: <?= (int) $linea['stock_actual'] ?></small>
                                <?php else: ?>
                                    <div class="text-danger">
                                        Producto no disponible o stock insuficiente.
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-3 text-md-right mt-3 mt-md-0">
                                <strong>S/ <?= number_format((float) $linea['subtotal'], 2, '.', ',') ?></strong>
                                <!-- Las acciones que modifican el carrito usan POST y token CSRF. -->
                                <form action="<?= BASE_URL ?>/tienda/carrito/quitar" method="post" class="mt-2">
                                    <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="producto_id" value="<?= (int) $linea['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        <i class="mdi mdi-delete-outline"></i> Quitar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Resumen del pedido</h5>
                    <div class="d-flex justify-content-between border-top pt-3">
                        <strong>Total</strong>
                        <strong>S/ <?= number_format((float) $total, 2, '.', ',') ?></strong>
                    </div>
                    <p class="small text-muted mt-3 mb-3">
                        El pedido quedará pendiente. No se realizará ningún cobro en línea; el pago se coordinará posteriormente.
                    </p>
                    <!-- Solo permite continuar si hay stock suficiente y el usuario inició sesión. -->
                    <?php if (!$puedeComprar): ?>
                        <div class="alert alert-warning">
                            Ajusta o quita los productos sin disponibilidad antes de continuar.
                        </div>
                    <?php elseif (!$logueado): ?>
                        <a class="btn btn-primary btn-block" href="<?= BASE_URL ?>/login">
                            Inicia sesión para finalizar
                        </a>
                    <?php else: ?>
                        <form action="<?= BASE_URL ?>/tienda/carrito/confirmar" method="post">
                            <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="btn btn-success btn-block" type="submit">
                                Confirmar pedido
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
