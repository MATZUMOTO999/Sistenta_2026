<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Nueva contraseña', ENT_QUOTES, 'UTF-8') ?> - SISVENTAS</title>
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/img/favicon.ico">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: #f3f5f8;
            min-height: 100vh;
        }

        .recovery-container {
            min-height: 100vh;
        }

        .recovery-card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 0 18px rgba(0, 0, 0, .12);
        }

        .logo {
            display: block;
            height: auto;
            margin: 0 auto 12px;
            max-width: 100%;
            width: 240px;
        }
    </style>
</head>

<body>
    <main class="container d-flex align-items-center justify-content-center recovery-container">
        <div class="col-md-7 col-lg-5">
            <section class="card recovery-card p-4">
                <div class="text-center">
                    <img src="<?= BASE_URL ?>/img/logo.jpg.png" alt="Logo SISVENTAS" class="logo">
                    <h1 class="h4 mb-2">Crear nueva contraseña</h1>
                    <p class="text-muted mb-4">La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un símbolo.</p>
                </div>

                <?php if (!empty($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars((string) $_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>/guardarNuevaPassword" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="data" value="<?= htmlspecialchars($data, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="form-group">
                        <label for="password">Nueva contraseña</label>
                        <div class="input-group">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password" aria-label="Mostrar contraseña">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirm">Confirmar contraseña</label>
                        <div class="input-group">
                            <input
                                type="password"
                                name="password_confirm"
                                id="password_confirm"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password_confirm" aria-label="Mostrar confirmación de contraseña">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Guardar contraseña</button>
                </form>
            </section>
        </div>
    </main>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function(button) {
            button.addEventListener('click', function() {
                const input = document.getElementById(this.dataset.togglePassword);
                const icon = this.querySelector('i');
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !show);
                icon.classList.toggle('fa-eye-slash', show);
            });
        });
    </script>
</body>

</html>
