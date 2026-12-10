<?php

namespace App\Controllers\Tienda;

use App\Models\Admin\Categorias;
use App\Models\Admin\Productos;
use Core\Auth;
use Core\Controller;

class CategoriasController extends Controller
{
    private const CATEGORY_IMAGES = [
        'Vestimenta Térmica' => 'vestimentaTermica.jpg',
        'Calzado de Montaña' => 'CalzadodeMontaña.jpg',
        'Equipamiento de Acampada' => 'EquipamientodeAcampada.jpg',
        'Navegación y Seguridad' => 'NavegaciónySeguridad1.jpg',
        'Cocina y Cocción' => 'CocinayCocción.jpg',
        'Repelentes y Protección' => 'RepelentesProtección.jpg',
        'Herramientas Multitarea' => 'HerramientasMultitarea.jpg',
        'Recipiente Hidratación' => 'RecipienteHidratación.jpg',
        'Comida de Aventura' => 'ComidadeAventura.jpg'
    ];

    private Categorias $categoriasModel;
    private Productos $productosModel;

    public function __construct()
    {
        parent::__construct();
        $this->categoriasModel = new Categorias();
        $this->productosModel = new Productos();
    }

    public function index(): void
    {
        $categorias = $this->categoriasModel->buscarParaTienda();
        $directorioImagenes = dirname(__DIR__, 3)
            . DIRECTORY_SEPARATOR . 'public'
            . DIRECTORY_SEPARATOR . 'img'
            . DIRECTORY_SEPARATOR . 'img.producto';

        foreach ($categorias as &$categoria) {
            $archivo = self::CATEGORY_IMAGES[$categoria['nombre']] ?? null;
            $ruta = $archivo === null ? null : $directorioImagenes . DIRECTORY_SEPARATOR . $archivo;
            $categoria['imagen'] = $ruta !== null && is_file($ruta)
                ? 'img/img.producto/' . $archivo
                : null;
        }
        unset($categoria);

        $this->view('tienda/categorias', [
            'isTienda' => true,
            'module' => 'tienda',
            'pageTitle' => 'Categorías',
            'categorias' => $categorias
        ]);
    }

    public function ver($id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $categoria = $id !== false && $id > 0
            ? $this->categoriasModel->ver($id)
            : false;

        if (!$categoria || (int) $categoria['activo'] !== 1) {
            http_response_code(404);
            $this->view('errors/404');
            exit;
        }

        $this->view('tienda/index', [
            'isTienda' => true,
            'module' => 'tienda',
            'pageTitle' => $categoria['nombre'],
            'productos' => $this->productosModel->buscarParaTienda(false, (int) $categoria['id']),
            'csrfToken' => Auth::csrfToken(),
            'categoria' => $categoria
        ]);
    }
}
