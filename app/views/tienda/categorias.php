<?php require __DIR__ . '/../layouts/header.php'; ?>
<style>
    .store-categories-section {
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.76), rgba(255, 255, 255, 0.76)),
            url("<?= BASE_URL ?>/img/fondo.jpg");
        background-position: center;
        background-size: cover;
        border-radius: 0.5rem;
        padding: 1.5rem;
    }

    .store-category-grid {
        display: grid;
        gap: 1.5rem;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    }

    .store-category-image-frame {
        align-items: center;
        background: #f1f3f5;
        display: flex;
        height: 190px;
        justify-content: center;
        overflow: hidden;
    }

    .store-category-image {
        height: 100%;
        object-fit: cover;
        width: 100%;
    }

    .store-category-placeholder {
        color: #64748b;
        font-size: 3rem;
    }

    .store-category-description {
        color: #6c757d;
        line-height: 1.5;
        min-height: 4.5rem;
    }

    @media (max-width: 575.98px) {
        .store-categories-section {
            padding: 1rem;
        }
    }
</style>

<section class="store-categories-section mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Categorías</h1>
            <p class="text-muted mb-0">Explora los productos por tipo de aventura.</p>
        </div>
        <a href="<?= BASE_URL ?>/tienda" class="btn btn-outline-primary mt-2">Ver todos los productos</a>
    </div>

    <?php if (empty($categorias)): ?>
        <div class="alert alert-info" role="status">No hay categorías disponibles.</div>
    <?php else: ?>
        <div class="store-category-grid">
            <?php foreach ($categorias as $categoria): ?>
                <article class="card shadow-sm h-100">
                    <div class="store-category-image-frame">
                        <?php if (!empty($categoria['imagen'])): ?>
                            <img
                                class="store-category-image"
                                src="<?= htmlspecialchars(BASE_URL . '/' . $categoria['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars((string) $categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy">
                        <?php else: ?>
                            <i class="store-category-placeholder mdi mdi-package-variant" aria-hidden="true"></i>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title">
                            <?= htmlspecialchars((string) $categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </h2>
                        <p class="store-category-description">
                            <?= htmlspecialchars((string) ($categoria['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p class="small text-muted mb-3">
                            <?= (int) $categoria['productos_disponibles'] ?>
                            <?= (int) $categoria['productos_disponibles'] === 1 ? 'producto disponible' : 'productos disponibles' ?>
                        </p>
                        <a
                            href="<?= BASE_URL ?>/tienda/categorias/ver/<?= (int) $categoria['id'] ?>"
                            class="btn btn-primary mt-auto">
                            Ver productos
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
