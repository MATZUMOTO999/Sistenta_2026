<?php

namespace App\Models\Tienda;

use Core\Model;
use PDO;

class Carrito extends Model
{
    public function buscarProductoDisponible(int $id): ?array
    {
        $sql = "SELECT p.id, p.nombre, p.precio_venta AS precio_regular, p.precio_oferta,
                       CASE WHEN p.precio_oferta IS NOT NULL AND p.precio_oferta < p.precio_venta
                            THEN p.precio_oferta ELSE p.precio_venta END AS precio_venta,
                       p.stock_actual
                FROM productos AS p
                INNER JOIN categorias AS c ON c.id = p.categoria_id
                WHERE p.id = :id
                  AND p.activo = 1
                  AND p.stock_actual > 0
                  AND c.activo = 1";
        $statement = self::$db->prepare($sql);
        $statement->execute([':id' => $id]);
        $producto = $statement->fetch(PDO::FETCH_ASSOC);
        return $producto ?: null;
    }

    public function buscarPorIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            static function (int $id): bool {
                return $id > 0;
            }
        )));

        if ($ids === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT p.id, p.nombre, p.precio_venta AS precio_regular, p.precio_oferta,
                       CASE WHEN p.precio_oferta IS NOT NULL AND p.precio_oferta < p.precio_venta
                            THEN p.precio_oferta ELSE p.precio_venta END AS precio_venta,
                       CASE WHEN p.precio_oferta IS NOT NULL AND p.precio_oferta < p.precio_venta
                            THEN 1 ELSE 0 END AS tiene_oferta,
                       p.stock_actual, p.activo,
                       c.nombre AS categoria_nombre, c.activo AS categoria_activa
                FROM productos AS p
                LEFT JOIN categorias AS c ON c.id = p.categoria_id
                WHERE p.id IN ({$placeholders})";
        $statement = self::$db->prepare($sql);
        $statement->execute($ids);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrarCompra(int $usuarioId, array $items): array
    {
        if ($usuarioId < 1 || $items === []) {
            throw new \DomainException('El carrito está vacío o la sesión de usuario no es válida.');
        }

        ksort($items, SORT_NUMERIC);
        $db = self::$db;
        $db->beginTransaction();

        try {
            $buscarProducto = $db->prepare(
                "SELECT p.id, p.nombre,
                        CASE WHEN p.precio_oferta IS NOT NULL AND p.precio_oferta < p.precio_venta
                             THEN p.precio_oferta ELSE p.precio_venta END AS precio_venta,
                        p.stock_actual
                 FROM productos AS p
                 INNER JOIN categorias AS c ON c.id = p.categoria_id
                 WHERE p.id = :id
                   AND p.activo = 1
                   AND c.activo = 1
                 FOR UPDATE"
            );
            $productos = [];
            $totalCentimos = 0;

            foreach ($items as $id => $cantidad) {
                $id = (int) $id;
                $cantidad = (int) $cantidad;
                if ($id < 1 || $cantidad < 1) {
                    throw new \DomainException('Hay un producto con cantidad inválida en el carrito.');
                }

                $buscarProducto->execute([':id' => $id]);
                $producto = $buscarProducto->fetch(PDO::FETCH_ASSOC);
                if (!$producto) {
                    throw new \DomainException('Uno de los productos ya no está disponible.');
                }
                if ((int) $producto['stock_actual'] < $cantidad) {
                    throw new \DomainException('El stock de uno de los productos no alcanza para la cantidad solicitada.');
                }

                $precioCentimos = (int) round((float) $producto['precio_venta'] * 100);
                $totalCentimos += $precioCentimos * $cantidad;
                $productos[] = [
                    'id' => $id,
                    'cantidad' => $cantidad,
                    'precio_centimos' => $precioCentimos
                ];
            }

            $total = number_format($totalCentimos / 100, 2, '.', '');
            $insertarVenta = $db->prepare(
                "INSERT INTO ventas (usuario_id, total_venta, estado, metodo_pago)
                 VALUES (:usuario_id, :total_venta, 'Pendiente', 'Por coordinar')"
            );
            $insertarVenta->execute([
                ':usuario_id' => $usuarioId,
                ':total_venta' => $total
            ]);
            $ventaId = (int) $db->lastInsertId();

            $insertarDetalle = $db->prepare(
                "INSERT INTO detalle_ventas
                    (venta_id, producto_id, cantidad, precio_unitario, subtotal)
                 VALUES (:venta_id, :producto_id, :cantidad, :precio_unitario, :subtotal)"
            );
            $descontarStock = $db->prepare(
                "UPDATE productos
                 SET stock_actual = stock_actual - :cantidad_restar
                 WHERE id = :id AND activo = 1 AND stock_actual >= :cantidad_minima"
            );

            foreach ($productos as $producto) {
                $precio = number_format($producto['precio_centimos'] / 100, 2, '.', '');
                $subtotal = number_format(
                    ($producto['precio_centimos'] * $producto['cantidad']) / 100,
                    2,
                    '.',
                    ''
                );
                $insertarDetalle->execute([
                    ':venta_id' => $ventaId,
                    ':producto_id' => $producto['id'],
                    ':cantidad' => $producto['cantidad'],
                    ':precio_unitario' => $precio,
                    ':subtotal' => $subtotal
                ]);
                $descontarStock->execute([
                    ':cantidad_restar' => $producto['cantidad'],
                    ':id' => $producto['id'],
                    ':cantidad_minima' => $producto['cantidad']
                ]);
                if ($descontarStock->rowCount() !== 1) {
                    throw new \DomainException('El stock cambió mientras se procesaba la compra. Revisa el carrito e inténtalo nuevamente.');
                }
            }

            $db->commit();
            return ['venta_id' => $ventaId, 'total' => $total];
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }
}
