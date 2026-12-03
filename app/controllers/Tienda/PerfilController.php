<?php

namespace App\Controllers\Tienda;

use App\Models\Admin\Usuarios;
use Core\Auth;
use Core\Controller;

class PerfilController extends Controller
{
    public function index()
    {
        $id = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id < 1) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $perfil = (new Usuarios())->verPerfil($id);
        if (!$perfil) {
            $_SESSION['flash_error'] = 'No se encontró la información de tu cuenta.';
            header('Location: ' . BASE_URL . (Auth::esAdmin() ? '/admin' : '/tienda'));
            exit;
        }

        $esAdmin = Auth::esAdmin();
        $this->view('tienda/perfil', [
            'isAdmin' => $esAdmin,
            'isTienda' => !$esAdmin,
            'module' => $esAdmin ? 'admin' : 'tienda',
            'pageTitle' => 'Mi perfil',
            'perfil' => $perfil
        ]);
    }
}
