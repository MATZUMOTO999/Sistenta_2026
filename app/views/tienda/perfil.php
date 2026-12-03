<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php $escapar = static fn($valor): string => htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8'); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <img class="rounded-circle mr-3" src="<?= BASE_URL ?>/img/user.png" alt="Foto de perfil" width="64" height="64">
                    <div>
                        <h4 class="mb-1"><?= $escapar(trim($perfil['nombre'] . ' ' . $perfil['apellidos'])) ?></h4>
                        <span class="badge badge-primary"><?= $escapar($perfil['rol']) ?></span>
                    </div>
                </div>

                <h5 class="mb-3">Información de la cuenta</h5>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nombre</dt>
                    <dd class="col-sm-8"><?= $escapar($perfil['nombre']) ?></dd>

                    <dt class="col-sm-4">Apellidos</dt>
                    <dd class="col-sm-8"><?= $escapar($perfil['apellidos']) ?></dd>

                    <dt class="col-sm-4">Correo electrónico</dt>
                    <dd class="col-sm-8"><?= $escapar($perfil['email']) ?></dd>

                    <dt class="col-sm-4">Teléfono</dt>
                    <dd class="col-sm-8"><?= $escapar($perfil['telefono'] ?: 'No registrado') ?></dd>

                    <dt class="col-sm-4">Fecha de registro</dt>
                    <dd class="col-sm-8"><?= $escapar($perfil['fecha_registro'] ?: 'No disponible') ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
