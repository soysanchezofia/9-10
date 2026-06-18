USE NEGOCIO_9_10


DELIMITER //
CREATE PROCEDURE ConsultarEmpleadoPorID(IN p_id_empleado INT)
BEGIN
    SELECT * FROM EMPLEADO
    WHERE Id_empleado = p_id_empleado;
END //

DELIMITER ;

DELIMITER //
CREATE PROCEDURE ConsultarProductoPorID(IN p_id_producto INT)
BEGIN
    SELECT * FROM PRODUCTO
    WHERE Id_producto = p_id_producto;
END //

DELIMITER //
CREATE PROCEDURE ConsultarEntradaProPorID(IN p_id_entrada INT)
BEGIN
    SELECT * FROM ENTRADA_PRODUCTO
    WHERE Id_entrada = p_id_entrada;
END //

DELIMITER ;

DELIMITER //
CREATE PROCEDURE ConsultarProveedoroPorID(IN p_id_proveedor INT)
BEGIN
    SELECT * FROM PROVEEDOR
    WHERE Id_proveedor = p_id_proveedor;
END //

DELIMITER ;

DELIMITER //

CREATE PROCEDURE ConsultarClientePorID(IN p_id_cliente INT)
BEGIN
    SELECT * FROM CLIENTE
    WHERE Id_cliente = p_id_cliente;
END //

DELIMITER ;

DELIMITER //
CREATE PROCEDURE ConsultarFacturaPorID(IN p_id_factura INT)
BEGIN
    SELECT * FROM FACTURA
    WHERE Id_factura = p_id_factura;
END //

DELIMITER ;

DELIMITER //
CREATE PROCEDURE ConsultarDetalleFactuPorID(IN p_id_detalle INT)
BEGIN
    SELECT * FROM DETALLE_FACTURA
    WHERE Id_detalle = p_id_detalle;
END //

DELIMITER ;

DELIMITER //
CREATE PROCEDURE ConsultarVentaPorID(IN p_id_venta INT)
BEGIN
    SELECT * FROM VENTA
    WHERE Id_venta = p_id_venta;
END //

DELIMITER ;

DELIMITER //
CREATE PROCEDURE ConsultarPagoPorID(IN p_id_pago INT)
BEGIN
    SELECT * FROM PAGO
    WHERE Id_pago = p_id_pago;
END //

DELIMITER ;

DELIMITER //
CREATE PROCEDURE ConsultarUsuarioPorID(IN p_id_Usuario INT)
BEGIN
    SELECT * FROM USUARIO
    WHERE Usuario = p_id_Usuario;
END //

DELIMITER ;

