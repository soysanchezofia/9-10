USE NEGOCIO_9_10

delimiter //
create procedure procedimiento_eliminar_empleado
(in Idempleado int)
begin 
delete from EMPLEADO
where Id_empleado = Idempleado;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_telefono_empleado
(in Idtelefonoemp int)
begin 
delete from TELEFONO_EMPLEADO
where Id_telefono_emp = Idtelefonoemp;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_email_empleado
(in Idemailempleado int)
begin 
delete from EMAIL_EMPLEADO
where Id_email_empleado = Idemailempleado;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_producto
(in Idproducto int)
begin 
delete from PRODUCTO
where Id_producto = Idproducto;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_entrada_producto
(in Identrada int)
begin 
delete from ENTRADA_PRODUCTO
where Id_entrada = Identrada;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_salida_producto
(in Idsalida int)
begin 
delete from SALIDA_PRODUCTO
where Id_salida = Idsalida;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_prveedor
(in Idproveedor int)
begin 
delete from PROVEEDOR
where Id_proveedor = Idproveedor;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_telefono_prveedor
(in Idtelprovee int)
begin 
delete from TELEFONO_PROVEEDOR
where Id_tel_provee = Idtelprovee;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_email_prveedor
(in Idemailprovee int)
begin 
delete from EMAIL_PROVEEDOR
where Id_email_provee = Idemailprovee;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_venta
(in Idventa int)
begin 
delete from VENTA
where Id_venta = Idventa;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_cliente
(in Idcliente int)
begin 
delete from CLIENTE
where Id_cliente = Idcliente;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_telefono_cliente
(in Idtelcli int)
begin 
delete from TELEFONO_CLIENTE
where Id_tel_cli = Idtelcli;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_email_cliente
(in Idemailcli int)
begin 
delete from EMAIL_CLIENTE
where Id_email_cli = Idemailcli;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_factura
(in Idfactura int)
begin 
delete from FACTURA
where Id_factura = Idfactura;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_pago
(in Idpago int)
begin 
delete from PAGO
where Id_pago = Idpago;
end//
delimiter ;



delimiter //
create procedure procedimiento_eliminar_usuario
(in Usu int)
begin 
delete from USUARIO
where Usuario = Usu;
end//
delimiter ;