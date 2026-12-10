ALTER TABLE productos
    ADD COLUMN precio_oferta DECIMAL(10, 2) NULL DEFAULT NULL AFTER precio_venta;
