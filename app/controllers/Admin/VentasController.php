<?php
namespace App\Controllers\Admin;

require_once __DIR__ . '/../../models/Admin/Ventas.php';

use App\Models\Admin\Ventas;
use Core\Controller;

class VentasController extends Controller
{
    protected $ventasModel;

    public function __construct()
    {
        parent::__construct();
        $this->ventasModel = new Ventas();
    }

    public function index()
    {
        $this->view('admin/ventas', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Ventas',
            'ventas' => $this->ventasModel->buscar()
        ]);
        exit;
    }
}
