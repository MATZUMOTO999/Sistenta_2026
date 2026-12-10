<?php

namespace App\Controllers\Tienda;

use App\Models\Admin\Productos;
use Core\Auth;
use Core\Controller;

class OfertasController extends Controller
{
    public function index()
    {
        $productos = (new Productos())->buscarParaTienda(true);

        $this->view('tienda/index', [
            'isTienda' => true,
            'pageTitle' => 'Ofertas',
            'module' => 'tienda',
            'productos' => $productos,
            'csrfToken' => Auth::csrfToken(),
            'soloOfertas' => true
        ]);
    }
}
