<?php

namespace App\Controllers\Tienda;

use App\Models\Tienda\Carrito as CarritoModel;
use Core\Auth;
use Core\Controller;
use PDOException;

class CarritoController extends Controller
{
    protected $carritoModel;

    public function __construct()
    {
        parent::__construct();
        $this->carritoModel = new CarritoModel();
    }

    public function index()
    {
        $carrito = $this->obtenerCarrito();
        $productos = $this->carritoModel->buscarPorIds(array_keys($carrito));
        $productosPorId = [];
        foreach ($productos as $producto) {
            $productosPorId[(int) $producto['id']] = $producto;
        }

        $lineas = [];
        $total = 0.0;
        $puedeComprar = $carrito !== [];
        $productoEliminado = false;
        foreach ($carrito as $id => $cantidad) {
            if (!isset($productosPorId[$id])) {
                unset($carrito[$id]);
                $puedeComprar = false;
                $productoEliminado = true;
                continue;
            }

            $producto = $productosPorId[$id];
            $disponible = (int) $producto['activo'] === 1
                && (int) $producto['categoria_activa'] === 1
                && (int) $producto['stock_actual'] >= $cantidad;
            $subtotal = round((float) $producto['precio_venta'] * $cantidad, 2);
            $lineas[] = [
                'id' => $id,
                'nombre' => $producto['nombre'],
                'categoria_nombre' => $producto['categoria_nombre'],
                'precio_venta' => $producto['precio_venta'],
                'stock_actual' => (int) $producto['stock_actual'],
                'cantidad' => $cantidad,
                'subtotal' => $subtotal,
                'disponible' => $disponible
            ];
            $total += $subtotal;
            $puedeComprar = $puedeComprar && $disponible;
        }
        $_SESSION['carrito'] = $carrito;

        if ($productoEliminado) {
            $_SESSION['flash_error'] = 'Se quitó un producto que ya no existe del carrito.';
        }

        $this->view('tienda/carrito', [
            'isTienda' => true,
            'module' => 'tienda',
            'pageTitle' => 'Carrito de compras',
            'lineas' => $lineas,
            'total' => $total,
            'puedeComprar' => $puedeComprar,
            'logueado' => Auth::user() !== null,
            'csrfToken' => Auth::csrfToken()
        ]);
    }

    public function agregar()
    {
        if (!$this->validarSolicitudPost()) {
            return;
        }

        $id = $this->enteroPositivo($_POST['producto_id'] ?? null);
        $cantidad = $this->enteroPositivo($_POST['cantidad'] ?? null);
        if ($id === null || $cantidad === null) {
            $this->redirigirConError('Selecciona un producto y una cantidad válida.');
        }

        $producto = $this->carritoModel->buscarProductoDisponible($id);
        if (!$producto) {
            $this->redirigirConError('El producto ya no está disponible.');
        }

        $carrito = $this->obtenerCarrito();
        $nuevaCantidad = ($carrito[$id] ?? 0) + $cantidad;
        if ($nuevaCantidad > (int) $producto['stock_actual']) {
            $this->redirigirConError('La cantidad solicitada supera el stock disponible.');
        }

        $carrito[$id] = $nuevaCantidad;
        $_SESSION['carrito'] = $carrito;
        $_SESSION['flash_success'] = 'Producto agregado al carrito.';
        header('Location: ' . BASE_URL . '/tienda');
        exit;
    }

    public function actualizar()
    {
        if (!$this->validarSolicitudPost()) {
            return;
        }

        $id = $this->enteroPositivo($_POST['producto_id'] ?? null);
        $cantidad = $this->enteroPositivo($_POST['cantidad'] ?? null);
        if ($id === null || $cantidad === null) {
            $this->redirigirConError('Ingresa una cantidad válida.');
        }

        $producto = $this->carritoModel->buscarProductoDisponible($id);
        if (!$producto) {
            $this->redirigirConError('El producto ya no está disponible para actualizar.');
        }
        if ($cantidad > (int) $producto['stock_actual']) {
            $this->redirigirConError('La cantidad solicitada supera el stock disponible.');
        }

        $carrito = $this->obtenerCarrito();
        if (!isset($carrito[$id])) {
            $this->redirigirConError('El producto no está en el carrito.');
        }
        $carrito[$id] = $cantidad;
        $_SESSION['carrito'] = $carrito;
        $_SESSION['flash_success'] = 'Cantidad actualizada.';
        header('Location: ' . BASE_URL . '/tienda/carrito');
        exit;
    }

    public function quitar()
    {
        if (!$this->validarSolicitudPost()) {
            return;
        }

        $id = $this->enteroPositivo($_POST['producto_id'] ?? null);
        if ($id === null) {
            $this->redirigirConError('No se pudo identificar el producto.');
        }

        $carrito = $this->obtenerCarrito();
        unset($carrito[$id]);
        $_SESSION['carrito'] = $carrito;
        $_SESSION['flash_success'] = 'Producto quitado del carrito.';
        header('Location: ' . BASE_URL . '/tienda/carrito');
        exit;
    }

    public function confirmar()
    {
        if (!$this->validarSolicitudPost()) {
            return;
        }

        if (Auth::user() === null || !Auth::validarSesion()) {
            $_SESSION['flash_error'] = 'Inicia sesión para finalizar la compra. Tu carrito se conservará.';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $carrito = $this->obtenerCarrito();
        if ($carrito === []) {
            $this->redirigirConError('Tu carrito está vacío.');
        }

        try {
            $venta = $this->carritoModel->registrarCompra(
                (int) $_SESSION['user_id'],
                $carrito
            );
        } catch (\DomainException $exception) {
            $this->redirigirConError($exception->getMessage());
        } catch (PDOException $exception) {
            error_log('Error al registrar compra: ' . $exception->getMessage());
            $this->redirigirConError('No se pudo registrar la compra. Inténtalo nuevamente.');
        }

        $_SESSION['carrito'] = [];
        $_SESSION['flash_success'] = 'Pedido #' . (int) $venta['venta_id']
            . ' registrado como pendiente. Total: S/ '
            . number_format((float) $venta['total'], 2, '.', ',')
            . '. El pago queda por coordinar.';
        header('Location: ' . BASE_URL . '/tienda');
        exit;
    }

    private function validarSolicitudPost(): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            echo 'Método no permitido.';
            return false;
        }

        $token = $_POST['_token'] ?? null;
        if (!is_string($token) || !Auth::validarCsrfToken($token)) {
            http_response_code(403);
            echo 'La solicitud expiró. Recarga la página e inténtalo nuevamente.';
            return false;
        }
        return true;
    }

    private function obtenerCarrito(): array
    {
        $carrito = $_SESSION['carrito'] ?? [];
        if (!is_array($carrito)) {
            return [];
        }

        $normalizado = [];
        foreach ($carrito as $id => $cantidad) {
            $id = $this->enteroPositivo($id);
            $cantidad = $this->enteroPositivo($cantidad);
            if ($id !== null && $cantidad !== null) {
                $normalizado[$id] = $cantidad;
            }
        }
        $_SESSION['carrito'] = $normalizado;
        return $normalizado;
    }

    private function enteroPositivo($value): ?int
    {
        if (!is_scalar($value)) {
            return null;
        }
        $integer = filter_var($value, FILTER_VALIDATE_INT);
        return $integer !== false && $integer > 0 ? $integer : null;
    }

    private function redirigirConError(string $mensaje): void
    {
        $_SESSION['flash_error'] = $mensaje;
        header('Location: ' . BASE_URL . '/tienda/carrito');
        exit;
    }
}
