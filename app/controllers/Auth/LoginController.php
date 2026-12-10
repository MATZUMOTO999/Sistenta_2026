<?php

namespace App\Controllers\Auth;

//require_once __DIR__ . '/../../../app/models/Sigi/DatosInstitucionales.php';
require_once __DIR__ . '/../../../vendor/autoload.php';

use Core\Controller;
use App\Utils\Mailer;
use PDO;
use PDOException;

class LoginController extends Controller
{

    public function __construct()
    {
        parent::__construct();
    }
    /* Formulario */
    public function index()
    {
        //$datosSistema = $this->objDatosSistema->buscar();
        $this->view('auth/login', [
            //'datosSistema' => $datosSistema,
            'pageTitle' => 'Iniciar Sesión',
            'module'    => 'auth'
        ]);
    }

    /* POST credenciales */
    public function acceder()
    {

        $correo  = $_POST['correo'] ?? '';
        $pass = $_POST['password'] ?? '';

        $db = (new \Core\Model())->getDB();

        $sql = "SELECT * FROM usuarios WHERE email = :correo AND activo = 1 LIMIT 1";  // CAMBIO REALIZADO: Se agregó "AND activo = 1" para filtrar solo usuarios activos
        $stmt = $db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);



        if ($user && password_verify($pass, $user['password_hash'])) {
            //guardamos el registro de session
            $llave = bin2hex(random_bytes(5));
            $token = password_hash($llave, PASSWORD_DEFAULT);

            $sql = "INSERT INTO sesiones (usuario_id, token, ip_address, user_agent, fecha_expiracion) VALUES (?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$user['id'], $llave, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'], date('Y-m-d H:i:s', strtotime('+4 hour'))]);

            $user['id_session'] = $db->lastInsertId();
            $user['token'] = $token;

            \Core\Auth::login($user);               // ← guarda sigi_user_id y sigi_user_name

            // --- CARGAR PERMISOS DEL USUARIO Y SETEAR MODULO/ROL ACTIVO ---
            $sql = "SELECT rol_id
                FROM usuarios
                WHERE id = ? ORDER BY rol_id DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute([$user['id']]);
            $_SESSION['permisos_usuario'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($user['rol_id'] == 1) {
                header('Location: ' . BASE_URL . '/admin');  // ← redirige a dashboard
            }elseif ($user['rol_id'] == 2) {
                header('Location: ' . BASE_URL . '/tienda');  // ← redirige a dashboard
            }
            
            exit;                                   // ← imprescindible
        }

        header('Location: ' . BASE_URL . '/login?error=1');
        exit;
    }
    public function salir()
    {
        \Core\Auth::logout();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }



    public function recuperar()
    {
        $this->view('auth/recuperar', [
            'pageTitle' => 'Recuperar contraseña',
            'csrfToken' => \Core\Auth::csrfToken()
        ]);
    }

    public function resetPassword()
    {
        if (!\Core\Auth::user()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $_SESSION['flash_error'] = 'Ingresa el correo de tu cuenta para recibir un enlace de recuperación.';
        header('Location: ' . BASE_URL . '/recuperar');
        exit;
    }

    public function enviarRecuperacion()
    {
        if (!$this->validarPostConCsrf()) {
            return;
        }

        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $_SESSION['flash_error'] = 'Ingresa un correo electrónico válido.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (Mailer::configurationError() !== null) {
            $_SESSION['flash_error'] = 'La recuperación por correo no está configurada. Comunícate con el administrador.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $db = (new \Core\Model())->getDB();
        try {
            $statement = $db->prepare(
                'SELECT id, nombre, apellidos, email
                 FROM usuarios
                 WHERE email = :email AND activo = 1
                 LIMIT 1'
            );
            $statement->execute([':email' => $email]);
            $user = $statement->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            error_log('Error al buscar usuario para recuperación: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'No se pudo procesar la solicitud. Inténtalo nuevamente.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (!$user) {
            $_SESSION['flash_success'] = 'Si el correo corresponde a una cuenta activa, recibirás instrucciones para restablecer la contraseña.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $token = (string) (time() + 1800) . bin2hex(random_bytes(10));
        try {
            $actualizarToken = $db->prepare(
                'UPDATE usuarios
                 SET reset_password = 1, token_password = :token
                 WHERE id = :id AND activo = 1'
            );
            $actualizarToken->execute([
                ':token' => $token,
                ':id' => $user['id']
            ]);
        } catch (PDOException $exception) {
            error_log('Error al guardar token de recuperación: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'No se pudo procesar la solicitud. Inténtalo nuevamente.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }
        if ($actualizarToken->rowCount() !== 1) {
            $_SESSION['flash_error'] = 'No se pudo procesar la solicitud. Inténtalo nuevamente.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $data = base64_encode((string) $user['id']);
        $resetBaseUrl = trim((string) getenv('SISVENTAS_BASE_URL'));
        $resetBaseUrl = rtrim($resetBaseUrl !== '' ? $resetBaseUrl : BASE_URL, '/');
        $resetUrl = $resetBaseUrl . '/restablecer?data=' . rawurlencode($data)
            . '&token=' . rawurlencode($token);
        $nombre = trim($user['nombre'] . ' ' . $user['apellidos']);
        $safeName = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
        $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8');
        $html = '<p>Hola ' . $safeName . ',</p>'
            . '<p>Recibimos una solicitud para restablecer la contraseña de tu cuenta SISVENTAS.</p>'
            . '<p><a href="' . $safeUrl . '">Crear una nueva contraseña</a></p>'
            . '<p>El enlace vence en 30 minutos. Si no solicitaste este cambio, ignora este correo.</p>';
        $alt = "Hola {$nombre},\n\n"
            . "Abre este enlace para restablecer tu contraseña (vence en 30 minutos):\n"
            . "{$resetUrl}\n\n"
            . 'Si no solicitaste este cambio, ignora este correo.';

        $result = Mailer::send(
            $user['email'],
            $nombre,
            'Restablecer contraseña de SISVENTAS',
            $html,
            $alt
        );
        if (!$result['ok']) {
            try {
                $limpiarToken = $db->prepare(
                    "UPDATE usuarios
                     SET reset_password = 0, token_password = ''
                     WHERE id = :id AND token_password = :token"
                );
                $limpiarToken->execute([
                    ':id' => $user['id'],
                    ':token' => $token
                ]);
            } catch (PDOException $exception) {
                error_log('Error al invalidar token de recuperación: ' . $exception->getMessage());
            }
            $_SESSION['flash_error'] = 'No se pudo enviar el correo de recuperación. Comunícate con el administrador.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $_SESSION['flash_success'] = 'Si el correo corresponde a una cuenta activa, recibirás instrucciones para restablecer la contraseña.';
        header('Location: ' . BASE_URL . '/recuperar');
        exit;
    }

    public function restablecer()
    {
        $token = $_GET['token'] ?? null;
        $data = $_GET['data'] ?? null;
        $id = is_string($token) && is_string($data)
            ? $this->obtenerIdDeRecuperacion($data, $token)
            : null;

        if ($id === null) {
            $_SESSION['flash_error'] = 'El enlace de recuperación es inválido o venció.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $db = (new \Core\Model())->getDB();
        try {
            $statement = $db->prepare(
                'SELECT id
                 FROM usuarios
                 WHERE id = :id AND token_password = :token
                   AND reset_password = 1 AND activo = 1
                 LIMIT 1'
            );
            $statement->execute([':id' => $id, ':token' => $token]);
            $tokenValido = (bool) $statement->fetchColumn();
        } catch (PDOException $exception) {
            error_log('Error al validar token de recuperación: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'No se pudo validar el enlace. Inténtalo nuevamente.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }
        if (!$tokenValido) {
            $_SESSION['flash_error'] = 'El enlace de recuperación es inválido o ya fue utilizado.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $this->view('auth/restablecer', [
            'token' => $token,
            'data' => $data,
            'pageTitle' => 'Nueva contraseña',
            'csrfToken' => \Core\Auth::csrfToken()
        ]);
    }

    public function guardarNuevaPassword()
    {
        if (!$this->validarPostConCsrf()) {
            return;
        }

        $token = $_POST['token'] ?? null;
        $data = $_POST['data'] ?? null;
        $password = $_POST['password'] ?? null;
        $confirmation = $_POST['password_confirm'] ?? null;
        $id = is_string($token) && is_string($data)
            ? $this->obtenerIdDeRecuperacion($data, $token)
            : null;

        if ($id === null) {
            $_SESSION['flash_error'] = 'El enlace de recuperación es inválido o venció.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (!is_string($password) || !is_string($confirmation)
            || $password === '' || $password !== $confirmation
        ) {
            $this->redirigirRestablecer($data, $token, 'Verifica que ambas contraseñas coincidan.');
        }
        if (strlen($password) < 8) {
            $this->redirigirRestablecer($data, $token, 'La contraseña debe tener al menos 8 caracteres.');
        }
        if (!preg_match('/[A-Z]/', $password)
            || !preg_match('/[0-9]/', $password)
            || !preg_match('/[\W]/', $password)
        ) {
            $this->redirigirRestablecer($data, $token, 'La contraseña debe incluir una mayúscula, un número y un símbolo.');
        }

        $db = (new \Core\Model())->getDB();
        try {
            $db->beginTransaction();
            $statement = $db->prepare(
                "UPDATE usuarios
                 SET password_hash = :password_hash,
                     reset_password = 0,
                     token_password = ''
                 WHERE id = :id AND token_password = :token
                   AND reset_password = 1 AND activo = 1"
            );
            $statement->execute([
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ':id' => $id,
                ':token' => $token
            ]);
            if ($statement->rowCount() !== 1) {
                $db->rollBack();
                $_SESSION['flash_error'] = 'El enlace de recuperación es inválido o ya fue utilizado.';
                header('Location: ' . BASE_URL . '/recuperar');
                exit;
            }

            $cerrarSesiones = $db->prepare(
                'UPDATE sesiones SET activa = 0 WHERE usuario_id = :id AND activa = 1'
            );
            $cerrarSesiones->execute([':id' => $id]);
            $db->commit();
        } catch (PDOException $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('Error al guardar contraseña recuperada: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'No se pudo actualizar la contraseña. Inténtalo nuevamente.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $_SESSION['flash_success'] = 'Contraseña actualizada. Ahora puedes iniciar sesión.';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    private function validarPostConCsrf(): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            echo 'Método no permitido.';
            return false;
        }

        $token = $_POST['csrf_token'] ?? null;
        if (!is_string($token) || !\Core\Auth::validarCsrfToken($token)) {
            http_response_code(403);
            echo 'La solicitud expiró. Recarga la página e inténtalo nuevamente.';
            return false;
        }
        return true;
    }

    private function obtenerIdDeRecuperacion(string $data, string $token): ?int
    {
        if (!preg_match('/^([0-9]{10})[a-f0-9]{20}$/', $token, $coincidencias)
            || (int) $coincidencias[1] <= time()
        ) {
            return null;
        }

        $idDecodificado = base64_decode($data, true);
        if ($idDecodificado === false) {
            return null;
        }
        $id = filter_var($idDecodificado, FILTER_VALIDATE_INT);
        return $id !== false && $id > 0 ? $id : null;
    }

    private function redirigirRestablecer(string $data, string $token, string $mensaje): void
    {
        $_SESSION['flash_error'] = $mensaje;
        header(
            'Location: ' . BASE_URL . '/restablecer?data='
            . rawurlencode($data) . '&token=' . rawurlencode($token)
        );
        exit;
    }
}
