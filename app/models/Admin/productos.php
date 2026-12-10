<?php
namespace App\Models\Admin;

use Core\Model;
use PDO;

// herencia abstracción encapsulación
// modelo de datos de productos
class Productos extends Model
{
    protected $table = 'productos';

    public function registrar($data)
    {
        $db = self::$db;
        $db->beginTransaction();
        try {
            $sql = "INSERT INTO {$this->table} (categoria_id, codigo_sku, nombre, descripcion, precio_venta, precio_oferta, stock_actual) VALUES (:categoria_id, :codigo_sku, :nombre, :descripcion, :precio_venta, :precio_oferta, :stock_actual)";
            $preparado = $db->prepare($sql);
            $preparado->execute([
                ':categoria_id' => $data['categoria_id'],
                ':codigo_sku' => $data['codigo_sku'],
                ':nombre' => $data['nombre'],
                ':descripcion' => $data['descripcion'],
                ':precio_venta' => $data['precio_venta'],
                ':precio_oferta' => ($data['precio_oferta'] ?? '') === '' ? null : $data['precio_oferta'],
                ':stock_actual' => $data['stock_actual']
            ]);

            $this->guardarImagenPrincipal((int) $db->lastInsertId(), (string) ($data['imagen_principal'] ?? ''));
            $db->commit();
            return true;
        } finally {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
        }
    }

    public function buscar(){
        $sql = "SELECT p.*, c.nombre AS categoria_nombre FROM {$this->table} p INNER JOIN categorias c ON p.categoria_id = c.id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC); 
    }

    public function buscarParaTienda(bool $soloOfertas = false, ?int $categoriaId = null): array
    {
        $filtroOfertas = $soloOfertas
            ? ' AND p.precio_oferta IS NOT NULL AND p.precio_oferta < p.precio_venta'
            : '';
        $filtroCategoria = '';
        $params = [];
        if ($categoriaId !== null) {
            $filtroCategoria = ' AND c.id = :categoria_id';
            $params[':categoria_id'] = $categoriaId;
        }
        $sql = "SELECT p.id, p.codigo_sku, p.nombre, p.descripcion,
                       p.precio_venta AS precio_regular, p.precio_oferta,
                       CASE WHEN p.precio_oferta IS NOT NULL AND p.precio_oferta < p.precio_venta
                            THEN p.precio_oferta ELSE p.precio_venta END AS precio_venta,
                       CASE WHEN p.precio_oferta IS NOT NULL AND p.precio_oferta < p.precio_venta
                            THEN p.precio_oferta ELSE p.precio_venta END AS precio_final,
                       CASE WHEN p.precio_oferta IS NOT NULL AND p.precio_oferta < p.precio_venta
                            THEN 1 ELSE 0 END AS tiene_oferta,
                       p.stock_actual, c.nombre AS categoria_nombre, ip.url_imagen AS imagen_principal,
                       COUNT(DISTINCT CASE WHEN v.estado <> 'Cancelado' THEN v.id END) AS ventas_realizadas,
                       COALESCE(SUM(CASE WHEN v.estado <> 'Cancelado' THEN dv.cantidad ELSE 0 END), 0) AS unidades_vendidas
                FROM {$this->table} AS p
                INNER JOIN categorias AS c ON c.id = p.categoria_id
                LEFT JOIN (
                    SELECT producto_id, MAX(url_imagen) AS url_imagen
                    FROM imagenes_producto
                    WHERE es_principal = 1
                    GROUP BY producto_id
                ) AS ip ON ip.producto_id = p.id
                LEFT JOIN detalle_ventas AS dv ON dv.producto_id = p.id
                LEFT JOIN ventas AS v ON v.id = dv.venta_id
                WHERE p.activo = 1
                  AND p.stock_actual > 0
                  AND c.activo = 1
                  {$filtroOfertas}
                  {$filtroCategoria}
                GROUP BY p.id, p.codigo_sku, p.nombre, p.descripcion,
                         p.precio_venta, p.precio_oferta, p.stock_actual, c.nombre, ip.url_imagen
                ORDER BY unidades_vendidas DESC, p.nombre ASC";
        $statement = self::$db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualiza un producto usando los campos normalizados que recibe del controlador.
    public function actualizar(array $data)
    {
        $db = self::$db;
        $db->beginTransaction();
        try {
            $sql = "UPDATE {$this->table}
                    SET categoria_id = :categoria_id,
                        codigo_sku = :codigo_sku,
                        nombre = :nombre,
                        descripcion = :descripcion,
                        precio_venta = :precio_venta,
                        precio_oferta = :precio_oferta,
                        stock_actual = :stock_actual,
                        activo = :activo
                    WHERE id = :id";
            $preparado = $db->prepare($sql);
            $actualizado = $preparado->execute([
                ':categoria_id' => $data['categoria_id'],
                ':codigo_sku' => $data['codigo_sku'],
                ':nombre' => $data['nombre'],
                ':descripcion' => $data['descripcion'],
                ':precio_venta' => $data['precio_venta'],
                ':precio_oferta' => ($data['precio_oferta'] ?? '') === '' ? null : $data['precio_oferta'],
                ':stock_actual' => $data['stock_actual'],
                ':activo' => $data['activo'],
                ':id' => $data['id']
            ]);

            if ($actualizado) {
                $this->guardarImagenPrincipal((int) $data['id'], (string) ($data['imagen_principal'] ?? ''));
            }

            $db->commit();
            return $actualizado;
        } finally {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
        }
    }

    public function ver(Int $id){
        $params = [':id' => $id];
        $sql = "SELECT p.*,
                       (SELECT ip.url_imagen
                        FROM imagenes_producto AS ip
                        WHERE ip.producto_id = p.id AND ip.es_principal = 1
                        ORDER BY ip.id
                        LIMIT 1) AS imagen_principal
                FROM {$this->table} AS p
                WHERE p.id = :id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetch(PDO::FETCH_ASSOC);
    }

    private function guardarImagenPrincipal(int $productoId, string $archivo): void
    {
        $db = self::$db;
        $consulta = $db->prepare(
            'SELECT id FROM imagenes_producto
             WHERE producto_id = :producto_id AND es_principal = 1
             ORDER BY id LIMIT 1'
        );
        $consulta->execute([':producto_id' => $productoId]);
        $imagenActualId = $consulta->fetchColumn();

        $desmarcar = $db->prepare(
            'UPDATE imagenes_producto SET es_principal = 0 WHERE producto_id = :producto_id'
        );
        $desmarcar->execute([':producto_id' => $productoId]);

        if ($archivo === '') {
            return;
        }

        $urlImagen = 'img/img.producto/' . basename($archivo);
        if ($imagenActualId !== false) {
            $guardar = $db->prepare(
                'UPDATE imagenes_producto
                 SET url_imagen = :url_imagen, es_principal = 1
                 WHERE id = :id AND producto_id = :producto_id'
            );
            $guardar->execute([
                ':url_imagen' => $urlImagen,
                ':id' => $imagenActualId,
                ':producto_id' => $productoId
            ]);
            return;
        }

        $guardar = $db->prepare(
            'INSERT INTO imagenes_producto (producto_id, url_imagen, es_principal)
             VALUES (:producto_id, :url_imagen, 1)'
        );
        $guardar->execute([
            ':producto_id' => $productoId,
            ':url_imagen' => $urlImagen
        ]);
    }
    //metodo editar
    public function editar($id){
        // Estas categorías se utilizan para llenar el selector del formulario.
        $categorias = $this->categoriasModel->categorias_select();
        //buscar un producto por id
        $producto = $this->productosModel->ver($id);
        //var_dump($producto); 
        // Envía a la vista los datos necesarios para renderizar el formulario.
        $this->view('admin/productos/editar', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'editar Producto',
            'categorias' => $categorias,
            'producto' => $producto
        ]);
        exit;
    }

    public function eliminar($id){
        $sql ="DELETE FROM " . $this->table . " WHERE id=:id";
        $params = [':id' => $id];
        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);
    }
}