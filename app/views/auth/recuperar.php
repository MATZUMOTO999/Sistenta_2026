<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Recuperar contraseña', ENT_QUOTES, 'UTF-8') ?> - SISVENTAS</title>
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/img/favicon.ico">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
                    <h1 class="h4 mb-2">¿Olvidaste tu contraseña?</h1>
                    <p class="text-muted mb-4">
                        Ingresa el correo asociado a tu cuenta y te enviaremos un enlace para restablecerla.
                    </p>
                </div>

                <?php if (!empty($_SESSION['flash_success'])): ?>
                    <div class="alert alert-success" role="status">
                        <?= htmlspecialchars((string) $_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php unset($_SESSION['flash_success']); ?>
                <?php endif; ?>

                <?php if (!empty($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars((string) $_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>

                <form id="formRecuperar" action="<?= BASE_URL ?>/enviarRecuperacion" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="nombre@ejemplo.com"
                            autocomplete="email"
                            required
                            autofocus>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Enviar enlace de recuperación</button>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-link btn-block">Volver al inicio de sesión</a>
                </form>
            </section>
        </div>
    </main>

    <script>
        document.getElementById('formRecuperar').addEventListener('submit', function() {
            const button = this.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Enviando…';
        });
    </script>
</body>

</html>
