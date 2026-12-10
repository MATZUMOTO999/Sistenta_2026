<?php

namespace App\Controllers\Tienda;

use Core\Controller;
use App\Models\Admin\Productos;

class HomeController extends Controller
{
    protected $productosModel;

    public function __construct()
    {
        parent::__construct();
        $this->productosModel = new Productos();
    }

    public function index()
    {
        $this->view('tienda/index', [
            'isTienda'  => true,
            'pageTitle' => 'Tienda',
            'module'    => 'tienda',
            'productos' => $this->productosModel->buscarParaTienda(),
            'csrfToken' => \Core\Auth::csrfToken()
        ]);
    }

}
