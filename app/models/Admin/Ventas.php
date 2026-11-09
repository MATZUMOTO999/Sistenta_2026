<?php
namespace App\Models\Admin;

use Core\Model;
use PDO;

class Ventas extends Model
{
    protected $table = 'ventas';
    protected $table_detalle = 'detalle_ventas';

    public function buscar()
    {
        $sql = "SELECT v.id AS venta_id, v.fecha_venta, v.estado, v.metodo_pago,
                       v.total_venta, u.nombre, u.apellidos
                FROM {$this->table} AS v
                JOIN usuarios AS u ON u.id = v.usuario_id
                ORDER BY v.fecha_venta DESC, v.id DESC";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ver_detalle_ventas_Id_producto(int $id)
    {
        $sql = "SELECT * FROM {$this->table_detalle} WHERE producto_id = :id";
        $params = [':id' => $id];
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }
}
